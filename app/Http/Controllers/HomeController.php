<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\User;
use App\Models\StructureMember;
use App\Models\Position;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil artikel terbaru
        $posts = Article::with(['author', 'category'])
            ->latest('published_at')
            ->limit(4)
            ->get();

        // Ambil user yang punya role Gembala (dari worshipRoles)
        $pastors = User::whereHas('worshipRoles', function ($query) {
            $query->where('name', 'Gembala');
        })->get();

        // Urutan kode posisi yang diinginkan
        $positionOrder = [
            'xefe_majelis', 'vice_majelis',
            'sekretaria_1', 'sekretaria_2',
            'tesoreira_1', 'tesoreira_2',
        ];

        // Ambil ID posisi sesuai urutan kode di atas
        $positionIds = Position::whereIn('code', $positionOrder)
            ->orderByRaw("FIELD(code, '" . implode("','", $positionOrder) . "')")
            ->pluck('id')
            ->toArray();

        // Mulai query struktur majelis aktif
        $structureMembersQuery = StructureMember::with(['user', 'position'])
            ->where('status', 'active');

        // Jika ada posisi, filter dan urutkan sesuai posisi
        if (!empty($positionIds)) {
            $structureMembersQuery = $structureMembersQuery
                ->whereIn('position_id', $positionIds)
                ->orderByRaw("FIELD(position_id, " . implode(',', $positionIds) . ")");
        } else {
            // Jika kosong, ambil data yang status aktif tapi tanpa filter posisi (atau bisa disesuaikan)
            $structureMembersQuery = $structureMembersQuery->whereIn('position_id', []);
        }

        $structureMembers = $structureMembersQuery->get();

        return view('home', compact('posts', 'pastors', 'structureMembers'));
    }
}
