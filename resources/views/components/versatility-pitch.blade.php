@php
    $ovrMap = $ovrPerPosisi ?? [];
    $getOvr = function (string $kode) use ($ovrMap): int {
        $val = $ovrMap[$kode] ?? 50;
        return is_array($val) ? (int) ($val['ovr'] ?? 50) : (int) $val;
    };

    $ovrST = $getOvr('STRIKER');
    $ovrWG = $getOvr('WINGER');
    $ovrCAM = $getOvr('GELANDANG_SERANG');
    $ovrCDM = $getOvr('GELANDANG_BERTAHAN');
    $ovrFB = $getOvr('BEK_SAYAP');
    $ovrCB = $getOvr('BEK_TENGAH');
    $ovrGK = $getOvr('KIPER');

    $posRatings = [
        'ST' => $ovrST, 'LS' => max(1, $ovrST - 1), 'RS' => max(1, $ovrST - 1),
        'CF' => max(1, $ovrST - 1), 'LF' => max(1, $ovrST - 2), 'RF' => max(1, $ovrST - 2),
        'LW' => $ovrWG, 'RW' => $ovrWG,
        'LM' => max(1, (int) round($ovrWG * 0.7 + $ovrCAM * 0.3)),
        'RM' => max(1, (int) round($ovrWG * 0.7 + $ovrCAM * 0.3)),
        'CAM' => $ovrCAM, 'LAM' => max(1, $ovrCAM - 1), 'RAM' => max(1, $ovrCAM - 1),
        'CM' => max(1, (int) round($ovrCAM * 0.6 + $ovrCDM * 0.4)),
        'LCM' => max(1, (int) round($ovrCAM * 0.6 + $ovrCDM * 0.4)),
        'RCM' => max(1, (int) round($ovrCAM * 0.6 + $ovrCDM * 0.4)),
        'CDM' => $ovrCDM, 'LDM' => max(1, $ovrCDM - 1), 'RDM' => max(1, $ovrCDM - 1),
        'LWB' => max(1, (int) round($ovrFB * 0.9 + $ovrWG * 0.1)),
        'RWB' => max(1, (int) round($ovrFB * 0.9 + $ovrWG * 0.1)),
        'LB' => $ovrFB, 'RB' => $ovrFB,
        'CB' => $ovrCB, 'LCB' => max(1, $ovrCB - 1), 'RCB' => max(1, $ovrCB - 1),
        'GK' => $ovrGK,
    ];

    $badgeClass = function (int $r): string {
        if ($r >= 80) return 'bg-emerald-600 border-emerald-500 text-white';
        if ($r >= 75) return 'bg-emerald-500 border-emerald-400 text-slate-950 font-black';
        if ($r >= 68) return 'bg-amber-400 border-amber-300 text-slate-950 font-black';
        if ($r >= 58) return 'bg-amber-600 border-amber-500 text-white font-bold';
        if ($r >= 48) return 'bg-orange-600 border-orange-500 text-white font-bold';
        return 'bg-rose-600 border-rose-500 text-white font-bold';
    };

    $rows = [
        ['LS', 'ST', 'RS'],
        ['LW', 'LF', 'CF', 'RF', 'RW'],
        ['LAM', 'CAM', 'RAM'],
        ['LM', 'LCM', 'CM', 'RCM', 'RM'],
        ['LDM', 'CDM', 'RDM'],
        ['LWB', 'LB', 'LCB', 'CB', 'RCB', 'RB', 'RWB'],
        ['GK'],
    ];
@endphp

<div class="space-y-3 w-full">
    <div class="flex items-center justify-between border-b border-slate-200 pb-2 text-xs">
        <span class="font-extrabold text-emerald-700 flex items-center gap-1.5">
            <span>⚽</span> Peta Fleksibilitas Posisi (27 Role · OVR 1–99)
        </span>
        <span class="text-[10px] text-slate-500 font-medium">Dihitung dari 17 Atribut Fisik &amp; Teknik</span>
    </div>

    <div class="relative rounded-2xl bg-gradient-to-b from-[#1b3b22] via-[#16331c] to-[#0f2414] border-2 border-emerald-700/60 p-3 sm:p-4 shadow-inner overflow-hidden">
        <div class="absolute inset-x-4 top-0 h-14 border-b-2 border-x-2 border-emerald-500/20 rounded-b-xl pointer-events-none"></div>
        <div class="absolute top-1/2 inset-x-0 -translate-y-1/2 h-px bg-emerald-500/20 pointer-events-none"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-16 h-16 border-2 border-emerald-500/20 rounded-full pointer-events-none"></div>
        <div class="absolute inset-x-4 bottom-0 h-14 border-t-2 border-x-2 border-emerald-500/20 rounded-t-xl pointer-events-none"></div>

        <div class="relative z-10 space-y-2.5 py-1">
            @foreach($rows as $row)
                <div class="flex justify-around items-center gap-1">
                    @foreach($row as $code)
                        @php $val = $posRatings[$code] ?? 50; @endphp
                        <div class="flex flex-col items-center justify-center p-0.5 hover:scale-110 transition-transform">
                            <span class="text-[10px] font-black text-slate-300 leading-none mb-0.5">{{ $code }}</span>
                            <div class="px-1.5 py-0.5 rounded text-[10px] sm:text-[11px] font-black border leading-none {{ $badgeClass($val) }}">
                                {{ $val }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</div>
