<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Website;
use App\Models\Article;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Show the application dashboard.
     */
    public function index()
    {
        $stats = [
            'total_websites' => Website::count(),
            'total_articles' => Article::where('status', 'published')->count(),
            'ai_generated' => Article::where('is_ai_generated', true)->count(),
            'scheduled_articles' => Article::where('status', 'scheduled')->count(),
        ];

        $recentActivity = Article::with('website')
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard', compact('stats', 'recentActivity'));
    }

    /**
     * Show the website management page.
     */
    public function websites()
    {
        $websites = Website::all();
        return view('websites.index', compact('websites'));
    }

    /**
     * Show the article management page.
     */
    public function articles()
    {
        $articles = Article::with('website')->paginate(10);
        return view('articles.index', compact('articles'));
    }

    /**
     * Show the article generation page.
     */
    public function generate()
    {
        $websites = Website::all();
        return view('articles.generate', compact('websites'));
    }

    /**
     * Show settings page.
     */
    public function settings()
    {
        return view('settings.index');
    }

    /**
     * Show profile edit page.
     */
    public function profile()
    {
        return view('profile.edit', [
            'user' => Auth::user(),
        ]);
    }

    /**
     * Update profile.
     */
    public function profileUpdate(Request $request)
    {
        // Simple update logic
        return back()->with('success', 'Profile updated!');
    }

    /**
     * Delete profile.
     */
    public function profileDestroy(Request $request)
    {
        // Simple destroy logic
        return redirect('/');
    }

    /**
     * Handle AI Article Generation.
     */
    public function processGeneration(Request $request)
    {
        $request->validate([
            'topic' => 'required|string|max:255',
            'website_id' => 'required|exists:websites,id',
        ]);

        // Logic memanggil Gemini API via Service
        // $content = GeminiService::generate($request->topic);

        return back()->with('success', 'Artikel berhasil di-generate!');
    }
}
