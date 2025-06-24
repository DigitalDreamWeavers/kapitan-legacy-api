<?php

namespace App\Console\Commands\Updates;

use Illuminate\Console\Command;

use App\Models\Account;
use App\Models\Module;

use App\Http\Repositories\Base\AccountPermissionRepository;

class CreateAccountPermissions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'create:account-permissions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();

        $this->permissionRepository = new AccountPermissionRepository;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $count = 0;

        $accounts = Account::where('account_type_id', 2)->get();

        $modules = Module::where('is_admin', 0)->get();

        foreach($accounts as $account):

            $position = $account->barangayAccount->barangayPosition;

            foreach($modules as $module):

                $account->permissions()->save(
                    $this->permissionRepository->new([
                        'module_id' => $module->id,
                        'access' => 1,
                        'index' => 1,
                        'store' => 1,
                        'update' => 1,
                        'destroy' => 1,
                    ])
                );

                $this->info($module->name . ' has been updated assigned to ' . $account->full_name);
            endforeach;

            $count++;

        endforeach;

        $this->info($count . ' accounts have been updated.');
    }
}
