@php
    $detailData = isset($detail) ? $detail : null;
    $pillClasses = isset($pillClass) ? $pillClass : 'rounded-md px-2 py-0.5 text-[11px] bg-white/90 text-slate-800 border border-slate-200/80';

    $labelMap = [
        'periode_tahun' => 'Tahun / Periode',
        'tahun_akademik' => 'Tahun Akademik',
        'asal_mahasiswa' => 'Asal Mahasiswa',
        'nama_wilayah' => 'Wilayah / Negara',
        'jumlah_mahasiswa_baru' => 'Jumlah Maba',
        'daya_tampung' => 'Daya Tampung',
        'pendaftar' => 'Pendaftar',
        'pendaftar_afirmasi' => 'Pendaftar Afirmasi',
        'pendaftar_khusus' => 'Pendaftar Keb. Khusus',
        'maba_reguler_diterima' => 'Maba Reguler',
        'maba_rpl_diterima' => 'Maba RPL',
        'aktif_reguler' => 'Aktif Reguler',
        'aktif_rpl' => 'Aktif RPL',
        'kondisi' => 'Kondisi',
        'jumlah' => 'Jumlah',
        'mata_kuliah' => 'Mata Kuliah',
        'sks' => 'SKS',
        'semester' => 'Semester',
        'profil_lulusan' => 'Profil Lulusan',
        'cpl' => 'CPL',
        'cpmk' => 'CPMK',
        'mk_semester' => 'MK & Semester',
        'jumlah_lulusan' => 'Jumlah Lulusan',
        'terlacak' => 'Terlacak',
        'waktu_tunggu_bulan' => 'Waktu Tunggu (Bulan)',
        'infokom' => 'Bidang Infokom',
        'non_infokom' => 'Bidang Non-Infokom',
        'multinasional_internasional' => 'Multinasional / Internasional',
        'nasional' => 'Nasional',
        'wirausaha' => 'Wirausaha',
        'jenis_kemampuan' => 'Jenis Kemampuan',
        'sangat_baik' => 'Sangat Baik (%)',
        'baik' => 'Baik (%)',
        'cukup' => 'Cukup (%)',
        'kurang' => 'Kurang (%)',
        'rencana_tindak_lanjut' => 'Rencana Tindak Lanjut',
        'link_bukti' => 'Link Bukti',
    ];

    $fmtLabel = function ($key) use ($labelMap) {
        $k = is_scalar($key) ? (string) $key : '';
        if ($k === '') {
            return '-';
        }
        if (isset($labelMap[$k])) {
            return $labelMap[$k];
        }
        return ucwords(str_replace('_', ' ', $k));
    };

    $fmtVal = function ($val) {
        if (is_null($val) || $val === '') {
            return '-';
        }
        if (is_array($val)) {
            $mapped = array_map(
                function ($item) {
                    if (is_scalar($item) || is_null($item)) {
                        return is_null($item) ? '-' : (string) $item;
                    }
                    return json_encode($item);
                },
                $val
            );
            return implode(', ', $mapped);
        }
        if (is_scalar($val)) {
            return (string) $val;
        }
        return json_encode($val);
    };

    $isEmptyOrZero = function ($val) {
        if (is_null($val) || $val === '') {
            return true;
        }
        if (is_numeric($val) && (float) $val === 0.0) {
            return true;
        }
        return false;
    };
@endphp

@if(!is_array($detailData) || empty($detailData))
    <span class="text-slate-400">-</span>
@elseif(isset($detailData['rows']) && is_array($detailData['rows']))
    @php $renderedAnyRow = false; @endphp
    <div class="flex flex-wrap gap-1.5">
        @foreach($detailData['rows'] as $i => $row)
            @php $rowNum = (int) $i + 1; @endphp
            @if(!is_array($row))
                @if(!$isEmptyOrZero($row))
                    @php $renderedAnyRow = true; @endphp
                    <span class="{{ $pillClasses }}">Data {{ $rowNum }}: <strong>{{ $fmtVal($row) }}</strong></span>
                @endif
            @else
                @php
                    $parts = [];
                    foreach ($row as $rk => $rv) {
                        if (in_array(strtolower((string) $rk), ['ts3', 'ts2', 'ts1', 'ts'], true)) {
                            continue;
                        }
                        if ($rv !== null && $rv !== '') {
                            $parts[] = $fmtLabel($rk) . ': ' . $fmtVal($rv);
                        }
                    }
                @endphp
                @if(!empty($parts))
                    @php $renderedAnyRow = true; @endphp
                    <span class="{{ $pillClasses }}"><strong>{{ implode(' • ', $parts) }}</strong></span>
                @endif
            @endif
        @endforeach
    </div>
    @if(!$renderedAnyRow)
        <span class="text-slate-400 italic">Rincian tahun/periode belum terisi</span>
    @endif
@else
    @php $renderedAnyField = false; @endphp
    <div class="flex flex-wrap gap-1.5">
        @foreach($detailData as $k => $v)
            @if($v === null || $v === '')
                @continue
            @endif
            @php $renderedAnyField = true; @endphp
            <span class="{{ $pillClasses }}">{{ $fmtLabel($k) }}: <strong>{{ $fmtVal($v) }}</strong></span>
        @endforeach
    </div>
    @if(!$renderedAnyField)
        <span class="text-slate-400 italic">-</span>
    @endif
@endif