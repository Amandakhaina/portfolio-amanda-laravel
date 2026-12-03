<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class PortfolioController extends Controller
{
    public function home()
    {
        $services = Service::where('is_active', true)
            ->latest()
            ->get();

        return view('index', compact('services'));
    }

    public function about()
    {
        return view('about');
    }

    public function project()
    {
        return view('project');
    }

    public function contact()
    {
        return view('contact');
    }

    public function layanan()
    {
        $services = Service::where('is_active', true)
            ->latest()
            ->get();

        return view('layanan', compact('services'));
    }

    public function sendMessage(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'gmail' => 'required|email|max:150',
            'isi' => 'required|string|max:5000',
        ]);

        try {
            Mail::raw(
                "Nama: {$data['nama']}\nEmail: {$data['gmail']}\nPesan: {$data['isi']}",
                function ($message) use ($data) {
                    $message->to(config('portfolio.to'))
                        ->subject('Pesan Baru dari Website Portfolio')
                        ->replyTo($data['gmail'], $data['nama']);
                }
            );
        } catch (\Throwable $e) {
            Log::error($e->getMessage());

            return back()->withInput()->withErrors([
                'mail' => 'Pesan gagal dikirim. Silakan coba lagi.'
            ]);
        }

        return redirect()->route('contact')
            ->with('success', 'Pesan berhasil dikirim!');
    }
}
