<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\Request;

class MaterialDiscussionController extends Controller
{
    public function show(Material $material)
    {
        $material->load(['batch', 'messages.author']);
        $user = auth()->user();

        if ($user->isPeserta()) {
            abort_unless($this->isApprovedPeserta($user, $material), 403);
        }

        $backUrl = $user->isStaff()
            ? route('admin.materials.show', $material)
            : route('peserta.materi.show', $material);

        $storeUrl = $user->isStaff()
            ? route('admin.materials.diskusi.store', $material)
            : route('peserta.materi.diskusi.store', $material);

        $isKatekisPengajar = $this->isKatekisPengajar($user, $material);
        $canPost = $this->canPost($user, $material);

        return view('materi.diskusi', compact('material', 'backUrl', 'storeUrl', 'canPost', 'isKatekisPengajar'));
    }

    public function store(Request $request, Material $material)
    {
        $request->validate([
            'body' => 'required|string|max:5000',
        ]);

        $user = auth()->user();
        abort_unless($this->canPost($user, $material), 403);

        $material->messages()->create([
            'user_id' => $user->id,
            'body'    => $request->body,
        ]);

        return back();
    }

    private function isKatekisPengajar($user, Material $material): bool
    {
        return $user->isKatekis() && $user->teachesBatch($material->batch);
    }

    private function isApprovedPeserta($user, Material $material): bool
    {
        return $user->isPeserta()
            && $material->batch->approvedPeserta()->where('users.id', $user->id)->exists();
    }

    private function canPost($user, Material $material): bool
    {
        if ($this->isKatekisPengajar($user, $material)) {
            return true;
        }

        $sudahDibuka = $material->messages()->exists();

        return $sudahDibuka && $this->isApprovedPeserta($user, $material);
    }
}
