@php
use App\Models\StructureMember;

// Array posisi yang sesuai levelnya
$positionsLevel1 = ['xefe_majelis'];
$positionsLevel2 = ['vice_majelis'];
$positionsLevel3 = ['sekretaria_1', 'sekretaria_2', 'tesoreira_1', 'tesoreira_2'];
$positionsLevel4 = ['bidang_pemuda', 'bidang_ibadah', 'bidang_sarana_1', 'bidang_sarana_2'];

// Ambil data sekaligus dari DB
$allPositions = array_merge($positionsLevel1, $positionsLevel2, $positionsLevel3, $positionsLevel4);

$members = StructureMember::with(['user', 'position'])
    ->where('status', 'active')
    ->whereHas('position', fn($q) => $q->whereIn('code', $allPositions))
    ->get()
    ->keyBy(fn($m) => $m->position->code);
@endphp

<section class="mb-5">
    <div class="d-flex align-items-center mb-4">
        <h2 class="h4 mb-0">Estrutura Organizasaun</h2>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <div class="org-chart">
                {{-- Level 1 --}}
                @if(isset($members['xefe_majelis']) && $members['xefe_majelis']->user)
                <div class="org-level text-center mb-4">
                    <div class="org-node mx-auto bg-primary text-white p-3 rounded" style="width: 280px;">
                        <h3 class="h5 mb-1">Xefe Majelis</h3>
                        <p class="mb-0 small">Senor {{ $members['xefe_majelis']->user->name }}</p>
                    </div>
                    <div class="org-connector-vertical mx-auto"></div>
                </div>
                @endif

                {{-- Level 2 --}}
                @if(isset($members['vice_majelis']) && $members['vice_majelis']->user)
                <div class="org-level text-center mb-4">
                    <div class="org-node mx-auto bg-success text-white p-3 rounded" style="width: 260px;">
                        <h3 class="h5 mb-1">Vice Majelis</h3>
                        <p class="mb-0 small">Senor {{ $members['vice_majelis']->user->name }}</p>
                    </div>
                    <div class="org-connector-vertical mx-auto"></div>
                </div>
                @endif

                {{-- Level 3 --}}
                <div class="org-level text-center d-flex justify-content-center gap-3 mb-4">
                    @foreach(['sekretaria_1', 'sekretaria_2'] as $code)
                        @if(isset($members[$code]) && $members[$code]->user)
                        <div class="org-node bg-info text-white p-3 rounded" style="width: 240px;">
                            <h3 class="h5 mb-1">{{ ucwords(str_replace('_', ' ', $code)) }}</h3>
                            <p class="mb-0 small">{{ $members[$code]->user->name }}</p>
                        </div>
                        @endif
                    @endforeach

                    @foreach(['tesoreira_1', 'tesoreira_2'] as $code)
                        @if(isset($members[$code]) && $members[$code]->user)
                        <div class="org-node bg-warning text-white p-3 rounded" style="width: 240px;">
                            <h3 class="h5 mb-1">{{ ucwords(str_replace('_', ' ', $code)) }}</h3>
                            <p class="mb-0 small">{{ $members[$code]->user->name }}</p>
                        </div>
                        @endif
                    @endforeach
                </div>

                {{-- Level 4 --}}
                <div class="org-level text-center d-flex justify-content-center gap-3">
                    @foreach(['bidang_pemuda', 'bidang_ibadah', 'bidang_sarana_1', 'bidang_sarana_2'] as $code)
                        @if(isset($members[$code]) && $members[$code]->user)
                        <div class="org-node bg-light p-3 rounded border" style="width: 220px;">
                            <h3 class="h5 mb-1">{{ ucwords(str_replace('_', ' ', $code)) }}</h3>
                            <p class="mb-0 small">{{ $members[$code]->user->name }}</p>
                        </div>
                        @endif
                    @endforeach
                </div>
            </div>

            <div class="mt-4 p-3 bg-light rounded">
                <p class="small text-muted mb-0">
                    <i class="bi bi-info-circle"></i><strong>Estrutura Prebisterial:</strong> 
                    Xefe Majelis mak sai lideransa boot iha organisasaun igreja. 
                    Maromak nia atan halao ministeriu iha seksaun espiritual ho kordenasaun husi majelis.
                </p>
            </div>
        </div>
    </div>
</section>
