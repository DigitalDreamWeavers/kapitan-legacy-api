<?php

namespace App\Console\Commands\Updates;

use Illuminate\Console\Command;

use App\Models\BarangayProfile;

use App\Http\Repositories\Base\BarangayInvoiceSettingRepository;

class CreateBarangayInvoiceSetting extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'create:barangay-invoice-setting';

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

        $this->invoiceSettingRepository = new BarangayInvoiceSettingRepository;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $count = 0;
        $barangays = BarangayProfile::get();

        foreach($barangays as $barangay):

            $checking = $barangay->invoiceSetting;

            if(!$checking):

                $barangay->invoiceSetting()->save(
                    $this->invoiceSettingRepository->new([
                        'domain_hosting' => $this->invoiceSettingRepository->defaultPricing['domain_hosting'],
                        'branding_sms' => $this->invoiceSettingRepository->defaultPricing['branding_sms'],
                        'regular_sms' => $this->invoiceSettingRepository->defaultPricing['regular_sms'],
                        'virtual_storage' => $this->invoiceSettingRepository->defaultPricing['virtual_storage'],
                    ])
                );
                

                $this->info($barangay->barangay_name . ' has been set.');
                $count++;
            endif;

        endforeach;

        $this->info($count . ' settings has been set.');
    }
}
