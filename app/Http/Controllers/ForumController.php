<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\ForumReply;
use App\Models\ForumTopic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ForumController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $selectedCategory = (string) $request->query('kategori', '');
        $statusFilter = (string) $request->query('status', 'all');

        if (! array_key_exists($selectedCategory, ForumTopic::CATEGORIES)) {
            $selectedCategory = '';
        }
        if (! in_array($statusFilter, ['all', 'solved', 'unsolved'], true)) {
            $statusFilter = 'all';
        }

        $topics = ForumTopic::with('user')
            ->withCount('replies')
            ->when($selectedCategory !== '', fn ($q) => $q->where('category', $selectedCategory))
            ->when($statusFilter === 'solved', fn ($q) => $q->where('is_solved', true))
            ->when($statusFilter === 'unsolved', fn ($q) => $q->where('is_solved', false))
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('body', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('is_pinned')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('forum.index', [
            'topics' => $topics,
            'categories' => ForumTopic::CATEGORIES,
            'selectedCategory' => $selectedCategory,
            'statusFilter' => $statusFilter,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('forum.create', [
            'categories' => ForumTopic::CATEGORIES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'in:informatika,kka,lab_jaringan,kurikulum,umum'],
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:5000'],
        ], [
            'category.required' => 'Kategori diskusi wajib dipilih.',
            'title.required' => 'Judul topik wajib diisi.',
            'body.required' => 'Isi pertanyaan atau diskusi wajib diisi.',
        ]);

        $topic = ForumTopic::create([
            'user_id' => Auth::id(),
            'category' => $validated['category'],
            'title' => $validated['title'],
            'slug' => $this->generateUniqueSlug($validated['title']),
            'body' => $validated['body'],
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => "Membuat topik forum: {$topic->title}.",
            'created_at' => now(),
        ]);

        return redirect()
            ->route('forum.show', $topic->slug)
            ->with('success', 'Topik diskusi berhasil dipublikasikan!');
    }

    public function show(string $slug): View
    {
        $topic = ForumTopic::with(['user', 'replies' => fn ($q) => $q->with('user')->orderByDesc('is_best_answer')->oldest()])
            ->where('slug', $slug)
            ->firstOrFail();

        $topic->increment('views_count');

        return view('forum.show', [
            'topic' => $topic,
            'categories' => ForumTopic::CATEGORIES,
        ]);
    }

    public function reply(Request $request, ForumTopic $topic): RedirectResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:3000'],
        ], [
            'body.required' => 'Isi balasan tidak boleh kosong.',
        ]);

        ForumReply::create([
            'forum_topic_id' => $topic->id,
            'user_id' => Auth::id(),
            'body' => $validated['body'],
        ]);

        return redirect()
            ->route('forum.show', $topic->slug)
            ->with('success', 'Balasan Anda berhasil dikirim.');
    }

    public function toggleSolved(ForumTopic $topic): RedirectResponse
    {
        $user = Auth::user();
        $canManage = $user->id === $topic->user_id || in_array($user->role, ['super_admin', 'pengurus', 'pembina'], true);
        abort_unless($canManage, 403);

        $topic->update(['is_solved' => ! $topic->is_solved]);

        return back()->with('success', $topic->is_solved ? 'Topik ditandai sudah terjawab.' : 'Topik dibuka kembali.');
    }

    public function togglePin(ForumTopic $topic): RedirectResponse
    {
        abort_unless(in_array(Auth::user()->role, ['super_admin', 'pengurus', 'pembina'], true), 403);

        $topic->update(['is_pinned' => ! $topic->is_pinned]);

        return back()->with('success', $topic->is_pinned ? 'Topik disematkan di atas.' : 'Sematkan topik dilepas.');
    }

    public function markBestAnswer(ForumTopic $topic, ForumReply $reply): RedirectResponse
    {
        $user = Auth::user();
        $canManage = $user->id === $topic->user_id || in_array($user->role, ['super_admin', 'pengurus', 'pembina'], true);
        abort_unless($canManage && $reply->forum_topic_id === $topic->id, 403);

        $topic->replies()->update(['is_best_answer' => false]);
        $reply->update(['is_best_answer' => true]);
        $topic->update(['is_solved' => true]);

        return back()->with('success', 'Jawaban terbaik berhasil ditandai.');
    }

    public function destroy(ForumTopic $topic): RedirectResponse
    {
        $user = Auth::user();
        $canManage = $user->id === $topic->user_id || in_array($user->role, ['super_admin', 'pengurus', 'pembina'], true);
        abort_unless($canManage, 403);

        $title = $topic->title;
        $topic->delete();

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => "Menghapus topik forum: {$title}.",
            'created_at' => now(),
        ]);

        return redirect()->route('forum.index')->with('success', 'Topik diskusi berhasil dihapus.');
    }

    public function destroyReply(ForumTopic $topic, ForumReply $reply): RedirectResponse
    {
        $user = Auth::user();
        $canManage = $user->id === $reply->user_id || in_array($user->role, ['super_admin', 'pengurus', 'pembina'], true);
        abort_unless($canManage && $reply->forum_topic_id === $topic->id, 403);

        $reply->delete();

        return back()->with('success', 'Balasan berhasil dihapus.');
    }

    protected function generateUniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'topik';
        $slug = $base;
        $counter = 2;

        while (ForumTopic::where('slug', $slug)->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
