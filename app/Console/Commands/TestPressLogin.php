<?php

namespace App\Console\Commands;

use App\Models\PressMembership;
use App\Models\PressLoginToken;
use App\Models\PrintingPress;
use App\Models\User;
use Illuminate\Console\Command;

class TestPressLogin extends Command
{
    protected $signature   = 'phms:test-press-login';
    protected $description = 'Test the one-time press login token system';

    public function handle(): int
    {
        $this->info('=== PRESS LOGIN TOKEN TEST ===');
        $this->newLine();

        $admin = User::where('email', 'admin@phms.test')->first();
        $presses = PrintingPress::where('status', 'active')->get();

        foreach ($presses as $press) {
            $ownerMembership = PressMembership::where('printing_press_id', $press->id)
                ->where('role', 'owner')->first()
                ?? PressMembership::where('printing_press_id', $press->id)->first();

            if (! $ownerMembership) {
                $this->warn("  {$press->name}: no members — skipping");
                continue;
            }

            $ownerUser = $ownerMembership->user;

            // Generate token
            $token = PressLoginToken::generate($press, $ownerUser, $admin);

            $this->line("  Press: <fg=cyan>{$press->name}</>");
            $this->line("  Owner: <fg=green>{$ownerUser->email}</> (role: {$ownerMembership->role})");
            $this->line("  Token: {$token->token}");
            $this->line("  URL:   http://127.0.0.1:8010/press-login/{$token->token}");
            $this->line("  Valid: ".($token->isValid() ? '<fg=green>YES</>' : '<fg=red>NO</>'));
            $this->line("  Expires: {$token->expires_at}");

            // Simulate consumption
            $found = PressLoginToken::where('token', $token->token)->first();
            if ($found && $found->isValid()) {
                $found->update(['used' => true]);
                $this->line("  Consumed: <fg=green>OK</> — would log in as {$ownerUser->email}");
            }
            $this->newLine();
        }

        $this->info('=== ALL PRESSES TESTED ===');

        return self::SUCCESS;
    }
}
