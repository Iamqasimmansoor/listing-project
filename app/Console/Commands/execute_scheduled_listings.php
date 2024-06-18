<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\System_setting;
use App\Models\Queue_listing;
use App\Models\Listing;
use Illuminate\Support\Facades\DB;

class execute_scheduled_listings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:execute_scheduled_listings';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            $get_system_setting = System_setting::where('key', 'exec_queue_records')->first();
            if(empty($get_system_setting)){
                $records_to_execute = 10;
            }else{
                $records_to_execute = (integer)$get_system_setting->value;
            }
            $get_scheduled_listings = Queue_listing::where('status', 1)->take($records_to_execute)->get();
            if($get_scheduled_listings->count() == 0 || empty($get_scheduled_listings)){
                \Log::critical('No Scheduled Listings Found');
            }
            foreach ($get_scheduled_listings as $value) {
                Listing::create([
                    'firstname' => $value->firstname,
                    'middlename' => $value->middlename,
                    'lastname' => $value->lastname,
                    'fullname' => $value->fullname,
                    'qualification' => $value->qualification,
                    'total_experience' => $value->total_experience,
                    'email' => $value->email,
                    'phone' => $value->phone,
                    'address' => $value->address,
                    'bio' => $value->bio,
                    'type' => $value->type,
                    'country_id' => $value->country_id,
                    'state_id' => $value->state_id,
                    'city_id' => $value->city_id,
                    'description' => $value->description,
                    'photo' => $value->photo,
                    'website' => $value->website,
                    'facebook' => $value->facebook,
                    'instagram' => $value->instagram,
                    'twitter' => $value->twitter,
                    'linkedIn' => $value->linkedIn,
                    'maps_location_link' => $value->maps_location_link,
                    'google_schema' => $value->google_schema
                ]);
            }
            
            foreach ($get_scheduled_listings as $v) {
                $v->delete();
            }

            \Log::critical('Executed Successfully');
        } catch (\Throwable $th) {
            \Log::critical('Execution Failed, Error : '.$th->getMessage());
        }
    }
}
