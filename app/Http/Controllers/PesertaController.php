<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pendaftaran;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Psy\Command\EditCommand;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\SearchRequest;
use App\Http\Requests\StorePendaftaranRequest;
use App\Http\Requests\UpdatePendaftaranRequest;

class PesertaController extends Controller
{
    public function index(SearchRequest $request)
    {
        // Ambil user yang sedang login
        $user = auth()->user();
        return view('peserta.profile', compact('user'));
    }

    public function store(StorePendaftaranRequest $request)
    {
        $credentials = $request->validated();
        // Log::info($credentials);
        try {
            // Simulate an error for demonstration purposes
            // throw new \Exception('Simulated exception');
            $credentials['user_id'] = auth()->id();
            $credentials['uuid'] = Str::uuid()->toString();
            Pendaftaran::create($credentials);
        } catch (\Exception $e) {
            Log::error('Error creating Pendaftaran: ' . $e->getMessage());
            return redirect()->route('pendaftaran')->with('error', 'Failed to create Pendaftaran. Please try again.');
        }
        // Pendaftaran::create($credentials);

        return redirect()->route('pendaftaran')->with('success', 'Pendaftaran created successfully.');
    }

    public function edit($uuid)
    {
        $pendaftaran = Pendaftaran::where('uuid', $uuid)->firstOrFail();
        return view('peserta.edit', compact('pendaftaran'));
    }

    public function update(UpdatePendaftaranRequest $request, $uuid)
    {
        // Log::info('Update method called with UUID: ' . $uuid);
        // Log::info('Request data: ', $request->all());

        $credentials = $request->validated();
        // Log::info('Validated data: ', $credentials);

        $pendaftaran = Pendaftaran::where('uuid', $uuid)->firstOrFail();
        // Log::info('Found pendaftaran: ', $pendaftaran->toArray());

        try {
            // Simulate an error for demonstration purposes
            // throw new \Exception('Simulated exception');
            $pendaftaran->update($credentials);
            // Log::info('Update successful');
        } catch (\Exception $e) {
            // Log::error('Error updating Pendaftaran: ' . $e->getMessage());
            return redirect()->route('pendaftaran')->with('error', 'Failed to update Pendaftaran. Please try again.');
        }
        // $pendaftaran->update($credentials);

        return redirect()->route('pendaftaran')->with('success', 'Pendaftaran updated successfully.');
    }

    public function destroy($uuid)
    {
        $pendaftaran = Pendaftaran::where('uuid', $uuid)->firstOrFail();
        $pendaftaran->delete();

        return redirect()->route('pendaftaran')->with('success', 'Pendaftaran deleted successfully.');
    }
}
