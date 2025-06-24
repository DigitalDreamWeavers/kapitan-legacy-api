<?php

namespace App\Console\Commands\Updates;

use Illuminate\Console\Command;

use App\Models\Invoice;

class UpdateInvoiceStartEndDates extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:invoice-start-end-dates';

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
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $count = 0;

        $invoices = Invoice::get();

        foreach($invoices as $invoice):

            $inclusions = $invoice->inclusions()->where('inclusion_type', 2)->orderBy('start_date', 'asc')->get();

            $startDate = '';
            $endDate = '';

            if (count($inclusions)):
                foreach($inclusions as $key => $inclusion):
                    if ($key == 0):
                        $startDate = $inclusion->start_date;
                    endif;

                    if ($key == count($inclusions)-1):
                        $endDate = $inclusion->end_date;
                    endif;
                endforeach;

                $invoice->update([
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'updated_by' => 1,
                ]);

                $this->info($invoice->code . ' has been updated.');

                $count++;
            endif;

        endforeach;

        $this->info($count . ' invoices have been updated.');
    }
}
