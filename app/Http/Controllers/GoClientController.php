<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GoClientController extends Controller
{
    public function showFromGo()
    {
           // This executes your public/go-client.php script
        $output = shell_exec('php ' . base_path('public/go-client.php'));

        // Decode the JSON your script returns
        $data = json_decode($output, true);

        // Return it as JSON to the browser
        return response()->json($data);
    }
}
