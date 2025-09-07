<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Google\Client;
use Google\Service\Sheets as GoogleSheets;
use Revolution\Google\Sheets\Facades\Sheets;

class SheetController extends Controller
{
    public function store(Request $request)
    {
        // Input Validation
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|string',
        ]);

        //  Google Client Maker
        $client = new Client();
        $client->setAuthConfig(config('sheets.service.file')); // credentials.json File
        $client->setScopes([GoogleSheets::SPREADSHEETS]);      // Permission set

        //  Service set
        Sheets::setService(new GoogleSheets($client));

        //  Bangladesh timezone set
        date_default_timezone_set('Asia/Dhaka'); 

        // Data Google Sheet-এ পাঠানো
        Sheets::spreadsheet(config('sheets.spreadsheet_id'))
            ->sheet(config('sheets.sheet'))
            ->append([
                [
                    $request->name,
                    $request->email,
                    $request->phone,
                    date('Y-m-d h:i:s A'),
                ]
            ]);

        return back()->with('success', '✅ Data successfully added to Google Sheet!');
    }
}


// dd($request->all());
// dd(file_exists(config('sheets.service.file')), config('sheets.service.file'));
//  dd(file_exists(config('sheets.service.file')));

