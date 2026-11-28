<?php

namespace App\Http\Middleware;

use App\Models\AuditLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BotBlockerMiddleware
{
    /**
     * Detect and block malicious automated scanners, exploit probes, and bot signatures.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $userAgent = strtolower($request->userAgent() ?? '');
        $uri = strtolower($request->getRequestUri());

        // 1. Signature of known malicious vulnerability scanners
        $badAgents = [
            'sqlmap', 'nikto', 'wpscan', 'acunetix', 'havij', 'dirbuster',
            'nessus', 'masscan', 'nmap', 'zgrab', 'morfeus', 'semrushbot',
            'mj12bot', 'dotbot'
        ];

        foreach ($badAgents as $bad) {
            if (str_contains($userAgent, $bad)) {
                AuditLog::log('bot_blocked', ['reason' => 'bad_user_agent', 'agent' => $userAgent]);
                return response()->json(['error' => 'Access Denied: Malicious scanner signature detected.'], 403);
            }
        }

        // 2. Suspicious probes & path traversal attempts
        $suspiciousProbes = [
            '../', '..\\', '/etc/passwd', '.env', 'phpinfo', 'wp-config',
            'wp-login.php', 'phpmyadmin', 'eval-stdin.php', 'cgi-bin',
            '.git/config', 'actuator/heapdump', 'shell.php'
        ];

        foreach ($suspiciousProbes as $probe) {
            if (str_contains($uri, $probe)) {
                AuditLog::log('exploit_probe_blocked', ['uri' => $uri, 'ip' => $request->ip()]);
                return response()->json(['error' => 'Access Denied: Forbidden resource inspection.'], 403);
            }
        }

        return $next($request);
    }
}
