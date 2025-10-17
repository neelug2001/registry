<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DnsController extends Controller
{
    // public function show($domain)
    // {
    //     $user = Auth::user();

    //     $adminNameServers = DB::table('name_servers')->first();

    //     $userCustomNSRecords = DB::table('user_name_server_records')
    //         ->where('user_id', $user->id)
    //         ->where('type', 'NS')
    //         ->where('name', $domain)
    //         ->orderBy('created_at')
    //         ->get();

    //     $isCustom = $userCustomNSRecords->count() > 0;

    //     return view('dns.manage', [
    //         'domain' => $domain,
    //         'adminNameServers' => $adminNameServers,
    //         'userCustomNSRecords' => $userCustomNSRecords,
    //         'isCustom' => $isCustom,
    //     ]);
    // }

    // public function save(Request $request, $domain)
    // {
    //     $user = Auth::user();

    //     $request->validate([
    //         'use_admin_ns' => 'required|boolean',
    //         'custom_ns' => 'array',
    //         'custom_ns.*' => 'nullable|string|max:255',
    //     ]);

    //     $useAdminNS = $request->input('use_admin_ns');

    //     if ($useAdminNS) {
    //         DB::table('user_name_server_records')
    //             ->where('user_id', $user->id)
    //             ->where('type', 'NS')
    //             ->where('name', $domain)
    //             ->delete();
    //     } else {
    //         DB::table('user_name_server_records')
    //             ->where('user_id', $user->id)
    //             ->where('type', 'NS')
    //             ->where('name', $domain)
    //             ->delete();

    //         $customNS = $request->input('custom_ns');

    //         foreach ($customNS as $ns) {
    //             if (!empty($ns)) {
    //                 DB::table('user_name_server_records')->insert([
    //                     'user_id' => $user->id,
    //                     'zone_id' => 0, 
    //                     'type' => 'NS',
    //                     'name' => $domain,
    //                     'data' => $ns,
    //                     'ttl' => null,
    //                     'priority' => null,
    //                     'weight' => null,
    //                     'port' => null,
    //                     'service' => null,
    //                     'protocol' => null,
    //                     'created_at' => now(),
    //                     'updated_at' => now(),
    //                 ]);
    //             }
    //         }
    //     }

    //     return redirect()->back()->with('success', 'DNS settings saved successfully.');
    // }



 public function show($domain)
{
    $user = Auth::user();

     $adminNameServers = DB::table('name_servers')->first();

     $userCustomNSRecords = DB::table('user_name_server_records')
        ->where('user_id', $user->id)
        ->where('type', 'NS')
        ->where('name', $domain)
        ->orderBy('created_at')
        ->get();

    $isCustom = $userCustomNSRecords->count() > 0;

    $algorithms = DB::table('algo_master')->get();

    $dnssecRecords = [];
    $userDnsRecord = $userCustomNSRecords->first();
    if ($userDnsRecord) {
        $dnssecRecords = DB::table('dns_security-extension')
            ->where('user_dns_server_id', $userDnsRecord->id)
            ->get();
    }

    return view('dns.manage', compact(
        'domain', 
        'adminNameServers', 
        'userCustomNSRecords', 
        'isCustom',
        'algorithms',
        'dnssecRecords',
        'userDnsRecord'
    ));
}



// public function save(Request $request, $domain)
// {
//     $user = Auth::user();

//     $request->validate([
//         'dnssec' => 'array',
//         'dnssec.*.key_tag' => 'nullable|integer',
//         'dnssec.*.algorithm' => 'nullable|string|max:255',
//         'dnssec.*.digest_type' => 'nullable|string|max:255',
//         'dnssec.*.digest' => 'nullable|string|max:2048',
//     ]);

//      $userDnsRecord = DB::table('user_name_server_records')
//         ->where('user_id', $user->id)
//         ->where('type', 'NS')
//         ->where('name', $domain)
//         ->first();

//     if ($userDnsRecord) {
//          DB::table('dns_security-extension')
//             ->where('user_dns_server_id', $userDnsRecord->id)
//             ->delete();

//          $dnssecInputs = $request->input('dnssec', []);

//         foreach ($dnssecInputs as $dnssec) {
//             if (!empty($dnssec['key_tag']) && !empty($dnssec['algorithm']) && !empty($dnssec['digest_type']) && !empty($dnssec['digest'])) {
//                 DB::table('dns_security-extension')->insert([
//                     'user_dns_server_id' => $userDnsRecord->id,
//                     'key_tag' => $dnssec['key_tag'],
//                     'algorithm' => $dnssec['algorithm'],
//                     'digest_type' => $dnssec['digest_type'],
//                     'digest' => $dnssec['digest'],
//                     'status' => 1,
//                     'created_at' => now(),
//                     'updated_at' => now(),
//                 ]);
//             }
//         }
//     }

//     return redirect()->back()->with('success', 'DNSSEC settings saved successfully.');
// }



public function save(Request $request, $domain)
{
    $user = Auth::user();

    $useAdminNS = $request->input('use_admin_ns');

     if ($useAdminNS) {
        DB::table('user_name_server_records')
            ->where('user_id', $user->id)
            ->where('type', 'NS')
            ->where('name', $domain)
            ->delete();
    } else {
        DB::table('user_name_server_records')
            ->where('user_id', $user->id)
            ->where('type', 'NS')
            ->where('name', $domain)
            ->delete();

        $customNS = $request->input('custom_ns', []);
        foreach ($customNS as $ns) {
            if (!empty($ns)) {
                DB::table('user_name_server_records')->insert([
                    'user_id' => $user->id,
                    'zone_id' => 0,
                    'type' => 'NS',
                    'name' => $domain,
                    'data' => $ns,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

     if ($request->input('enable_dnssec') == '1') {
        $userDnsRecord = DB::table('user_name_server_records')
            ->where('user_id', $user->id)
            ->where('type', 'NS')
            ->where('name', $domain)
            ->first();

        if ($userDnsRecord) {
            DB::table('dns_security-extension')
                ->where('user_dns_server_id', $userDnsRecord->id)
                ->delete();

            $dnssecInputs = $request->input('dnssec', []);
            foreach ($dnssecInputs as $dnssec) {
                if (!empty($dnssec['key_tag']) && !empty($dnssec['algorithm']) && !empty($dnssec['digest_type']) && !empty($dnssec['digest'])) {
                    DB::table('dns_security-extension')->insert([
                        'user_dns_server_id' => $userDnsRecord->id,
                        'key_tag' => $dnssec['key_tag'],
                        'algorithm' => $dnssec['algorithm'],
                        'digest_type' => $dnssec['digest_type'],
                        'digest' => $dnssec['digest'],
                        'status' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }

    return redirect()->back()->with('success', 'DNS & DNSSEC settings saved.');
}



}
