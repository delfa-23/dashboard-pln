<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>Detail Pekerjaan {{ $user->name }} - PLN UPT Bekasi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --pln-blue: #0033A0;
            --pln-yellow: #FFD100;
            --pln-light-blue: #0056B3;
            --pln-light-yellow: #FFE066;
            --pln-bg: #F5F7FF;
            --pln-gray: #6C757D;
            --pln-light-gray: #E9ECEF;
            --pln-success: #28A745;
            --pln-warning: #FFC107;
            --pln-danger: #DC3545;
            --pln-info: #17A2B8;
            --pln-dark: #343A40;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7ff 0%, #eef2f9 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Page Header */
        .page-header {
            background: linear-gradient(135deg, var(--pln-blue), var(--pln-light-blue));
            border-radius: 20px;
            padding: 25px 30px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            box-shadow: 0 10px 30px rgba(0, 51, 160, 0.2);
            position: relative;
            overflow: hidden;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .header-title {
            display: flex;
            align-items: center;
            gap: 20px;
            position: relative;
            z-index: 1;
        }

        .header-icon {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(10px);
        }

        .header-icon i {
            font-size: 30px;
            color: var(--pln-yellow);
        }

        .header-text h1 {
            color: white;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .header-text p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 15px;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 25px;
            background: white;
            color: var(--pln-blue);
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.3s ease;
            position: relative;
            z-index: 1;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .back-btn:hover {
            transform: translateX(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            background: #f8f9fa;
        }

        /* Table Styles */
        .table-container {
            background: white;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(0, 51, 160, 0.1);
            overflow-x: auto;
        }

        .job-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1000px;
        }

        .job-table thead tr {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-bottom: 3px solid var(--pln-blue);
        }

        .job-table th {
            padding: 18px 15px;
            text-align: left;
            font-weight: 700;
            color: var(--pln-blue);
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }

        .job-table th:first-child {
            border-top-left-radius: 12px;
        }

        .job-table th:last-child {
            border-top-right-radius: 12px;
        }

        .job-table tbody tr {
            border-bottom: 1px solid #e9ecef;
            transition: all 0.3s ease;
        }

        .job-table tbody tr:hover {
            background: linear-gradient(135deg, #f8f9fa, #ffffff);
            box-shadow: 0 5px 15px rgba(0, 51, 160, 0.1);
            transform: translateY(-2px);
        }

        .job-table td {
            padding: 20px 15px;
            vertical-align: top;
            font-size: 14px;
            color: var(--pln-dark);
        }

        /* Type Badges */
        .type-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.3px;
            text-transform: uppercase;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .type-rutin {
            background: linear-gradient(135deg, var(--pln-blue), var(--pln-light-blue));
            color: white;
        }

        .type-non_rutin {
            background: linear-gradient(135deg, var(--pln-warning), #e0a800);
            color: var(--pln-dark);
        }

        .type-lainnya {
            background: linear-gradient(135deg, var(--pln-gray), #868e96);
            color: white;
        }

        /* Status Badges */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.3px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            width: fit-content;
        }

        .status-progress {
            background: linear-gradient(135deg, #007bff, #00b0ff);
            color: white;
        }

        .status-progress i {
            animation: spin 2s linear infinite;
        }

        .status-not-yet {
            background: linear-gradient(135deg, var(--pln-gray), #868e96);
            color: white;
        }

        .status-finish {
            background: linear-gradient(135deg, var(--pln-success), #20c997);
            color: white;
        }

        .status-cancelled {
            background: linear-gradient(135deg, var(--pln-danger), #c82333);
            color: white;
        }

        .status-unknown {
            background: linear-gradient(135deg, var(--pln-dark), #495057);
            color: white;
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* Deadline */
        .deadline {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            background: #f8f9fa;
            border-radius: 10px;
            margin-top: 8px;
            font-size: 13px;
            border: 1px solid #e9ecef;
        }

        .deadline i {
            color: var(--pln-blue);
        }

        .deadline.urgent {
            background: linear-gradient(135deg, rgba(255, 193, 7, 0.1), rgba(255, 193, 7, 0.05));
            border: 1px solid var(--pln-warning);
            color: #856404;
            animation: pulse 2s infinite;
        }

        .deadline.urgent i {
            color: var(--pln-warning);
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(255, 193, 7, 0.4);
            }
            70% {
                box-shadow: 0 0 0 5px rgba(255, 193, 7, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(255, 193, 7, 0);
            }
        }

        /* Links */
        .job-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: 8px;
            color: var(--pln-blue);
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            margin: 2px 0;
            transition: all 0.3s ease;
            border: 1px solid #dee2e6;
        }

        .job-link:hover {
            background: linear-gradient(135deg, var(--pln-blue), var(--pln-light-blue));
            color: white;
            transform: translateX(5px);
            border-color: transparent;
        }

        .tutorial-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            border-radius: 8px;
            color: var(--pln-blue);
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            margin: 2px 0;
            transition: all 0.3s ease;
            border: 1px solid #90caf9;
        }

        .tutorial-link:hover {
            background: linear-gradient(135deg, var(--pln-blue), var(--pln-light-blue));
            color: white;
            transform: translateY(-2px);
            border-color: transparent;
        }

        /* Action Buttons */
        .action-group {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .edit-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: linear-gradient(135deg, var(--pln-yellow), var(--pln-light-yellow));
            color: var(--pln-dark);
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 13px;
            transition: all 0.3s ease;
            border: none;
            box-shadow: 0 3px 8px rgba(255, 209, 0, 0.2);
        }

        .edit-btn:hover {
            background: linear-gradient(135deg, var(--pln-light-yellow), var(--pln-yellow));
            transform: translateY(-2px);
            box-shadow: 0 5px 12px rgba(255, 209, 0, 0.3);
        }

        .delete-form {
            display: inline-block;
        }

        .delete-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: linear-gradient(135deg, var(--pln-danger), #c82333);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 3px 8px rgba(220, 53, 69, 0.2);
        }

        .delete-btn:hover {
            background: linear-gradient(135deg, #c82333, var(--pln-danger));
            transform: translateY(-2px);
            box-shadow: 0 5px 12px rgba(220, 53, 69, 0.3);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            border: 2px dashed #e9ecef;
        }

        .empty-state i {
            font-size: 60px;
            color: var(--pln-blue);
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .empty-state h3 {
            color: var(--pln-blue);
            font-size: 22px;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: var(--pln-gray);
            margin-bottom: 20px;
        }

        /* Tooltip */
        [data-tooltip] {
            position: relative;
            cursor: help;
        }

        [data-tooltip]:before {
            content: attr(data-tooltip);
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%);
            padding: 5px 10px;
            background: var(--pln-dark);
            color: white;
            font-size: 12px;
            border-radius: 4px;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 10;
        }

        [data-tooltip]:hover:before {
            opacity: 1;
            visibility: visible;
            bottom: calc(100% + 5px);
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding: 10px;
            }

            .page-header {
                padding: 20px;
            }

            .header-icon {
                width: 50px;
                height: 50px;
            }

            .header-icon i {
                font-size: 24px;
            }

            .header-text h1 {
                font-size: 22px;
            }

            .header-text p {
                font-size: 13px;
            }

            .back-btn {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .header-title {
                flex-direction: column;
                text-align: center;
            }

            .action-group {
                flex-direction: column;
            }

            .edit-btn,
            .delete-btn {
                width: 100%;
                justify-content: center;
            }
        }

        /* Print Styles */
        @media print {
            body {
                background: white;
                padding: 0;
            }

            .page-header,
            .back-btn,
            .action-group {
                display: none;
            }

            .table-container {
                box-shadow: none;
                border: 1px solid #ccc;
            }

            .job-table tbody tr:hover {
                background: none;
                transform: none;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <div class="header-title">
                <div class="header-icon">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <div class="header-text">
                    <h1>Detail Pekerjaan {{ $user->name }}</h1>
                    <p>Manajemen pekerjaan per user</p>
                </div>
            </div>
            <a href="{{ route('admin.user.index') }}" class="back-btn">
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar User
            </a>
        </div>

        <!-- Table Section -->
        @if ($pekerjaan->count() > 0)
            <div class="table-container">
                <table class="job-table">
                    <thead>
                        <tr>
                            <th width="20%">Pekerjaan</th>
                            <th width="20%">Tipe / Status / Deadline</th>
                            <th width="20%">Langkah Kerja</th>
                            <th width="25%">Catatan</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pekerjaan as $p)
                            @php
                                // Parse data
                                $pekerjaanList = is_array($p->pekerjaan) ? $p->pekerjaan : json_decode($p->pekerjaan, true) ?? [];
                                $tutorialList = is_array($p->tutorial) ? $p->tutorial : json_decode($p->tutorial, true) ?? [];
                                $linkList = is_array($p->link_pekerjaan) ? $p->link_pekerjaan : json_decode($p->link_pekerjaan, true) ?? [];

                                // Type badge
                                $typeClass = match($p->type) {
                                    'rutin' => 'type-rutin',
                                    'non_rutin' => 'type-non_rutin',
                                    'lainnya' => 'type-lainnya',
                                    default => 'type-lainnya',
                                };

                                // Status badge
                                $statusClass = match($p->status) {
                                    'progress' => 'status-progress',
                                    'not_yet' => 'status-not-yet',
                                    'finish' => 'status-finish',
                                    'cancelled' => 'status-cancelled',
                                    default => 'status-unknown',
                                };

                                // Status icon
                                $statusIcon = match($p->status) {
                                    'progress' => 'fa-spinner fa-spin',
                                    'not_yet' => 'fa-clock',
                                    'finish' => 'fa-check-circle',
                                    'cancelled' => 'fa-times-circle',
                                    default => 'fa-circle',
                                };

                                // Deadline
                                $deadline = $p->deadline ? \Carbon\Carbon::parse($p->deadline)->startOfDay() : null;
                                $today = now()->startOfDay();
                                $isUrgent = false;
                                $isPast = false;
                                $deadlineText = '';

                                if ($deadline) {
                                    $daysUntil = $today->diffInDays($deadline, false);
                                    $isPast = $daysUntil < 0;
                                    $isUrgent = $daysUntil >= 0 && $daysUntil <= 3;

                                    if ($daysUntil < 0) $deadlineText = 'Terlambat ' . abs($daysUntil) . ' hari';
                                    elseif ($daysUntil == 0) $deadlineText = 'Hari ini';
                                    elseif ($daysUntil <= 3) $deadlineText = $daysUntil . ' hari lagi';
                                }
                            @endphp

                            <tr>
                                <!-- Pekerjaan Column -->
                                <td>
                                    <div style="display: flex; flex-direction: column; gap: 5px;">
                                        @foreach ($pekerjaanList as $item)
                                            @php
                                                $nama = is_array($item) ? ($item['nama'] ?? '-') : $item;
                                                $link = is_array($item) ? ($item['link'] ?? '#') : '#';
                                            @endphp
                                            <a href="{{ $link }}" target="_blank" class="job-link" data-tooltip="Buka link pekerjaan">
                                                <i class="fas fa-briefcase"></i>
                                                <strong>{{ $nama }}</strong>
                                            </a>
                                        @endforeach

                                        @foreach ($linkList as $link)
                                            @if(is_string($link) && filter_var($link, FILTER_VALIDATE_URL))
                                            @endif
                                        @endforeach
                                    </div>
                                </td>

                                <!-- Tipe / Status / Deadline Column -->
                                <td>
                                    <div style="display: flex; flex-direction: column; gap: 8px;">
                                        <!-- Type Badge -->
                                        <span class="type-badge {{ $typeClass }}">
                                            <i class="fas fa-tag"></i>
                                            {{ strtoupper(str_replace('_', ' ', $p->type)) }}
                                        </span>

                                        <!-- Status Badge -->
                                        <span class="status-badge {{ $statusClass }}">
                                            <i class="fas {{ $statusIcon }}"></i>
                                            {{ ucwords(str_replace('_', ' ', $p->status)) }}
                                        </span>

                                        <!-- Deadline -->
                                        <div class="deadline {{ $isUrgent || $isPast ? 'urgent' : '' }}">
                                            <i class="far fa-calendar-alt"></i>
                                            @if($deadline)
                                                <span data-tooltip="{{ $deadline->format('l, d F Y') }}">
                                                    {{ $deadline->format('d M Y') }}
                                                </span>
                                                @if($deadlineText)
                                                    <strong data-tooltip="{{ $isPast ? 'Melewati deadline' : 'Sisa waktu' }}">
                                                        ({{ $deadlineText }})
                                                    </strong>
                                                @endif
                                            @else
                                                <span style="font-style:italic;">Tidak ada deadline</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <!-- Tutorial Column -->
                                <td>
                                    <div style="display: flex; flex-direction: column; gap: 5px;">
                                        @if(!empty($tutorialList))
                                            @foreach ($tutorialList as $t)
                                                @php
                                                    $tName = is_array($t) ? ($t['nama'] ?? 'Lihat Tutorial') : $t;
                                                    $tLink = is_array($t) ? ($t['link'] ?? null) : null;
                                                @endphp
                                                @if($tLink && filter_var($tLink, FILTER_VALIDATE_URL))
                                                    <a href="{{ $tLink }}" target="_blank" class="tutorial-link" data-tooltip="Buka tutorial">
                                                        <i class="fas fa-play-circle"></i> {{ $tName }}
                                                    </a>
                                                @else
                                                    <span style="color: var(--pln-gray); font-style:italic; display: flex; align-items: center; gap: 8px; padding: 4px 0;">
                                                        <i class="fas fa-ban" style="color: var(--pln-danger);"></i>
                                                        {{ $tName }}
                                                    </span>
                                                @endif
                                            @endforeach
                                        @else
                                            <span style="color: var(--pln-gray); font-style:italic; display: flex; align-items: center; gap: 8px;">
                                                <i class="fas fa-ban" style="color: var(--pln-danger);"></i>
                                                Tidak ada tutorial
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                <!-- Catatan Column -->
                                <td>
                                    @if($p->catatan)
                                        <div style="background: #f8f9fa; padding: 12px; border-radius: 10px; border-left: 4px solid var(--pln-blue);">
                                            <p style="margin: 0; font-size: 13px; line-height: 1.6; color: var(--pln-dark);">
                                                <i class="fas fa-quote-right" style="color: var(--pln-yellow); opacity: 0.5; margin-right: 8px;"></i>
                                                {{ \Illuminate\Support\Str::limit($p->catatan, 80) }}
                                            </p>
                                            @if(strlen($p->catatan) > 80)
                                                <span style="font-size: 11px; color: var(--pln-blue); margin-top: 5px; display: block;" data-tooltip="{{ $p->catatan }}">
                                                    <i class="fas fa-info-circle"></i> Klik untuk detail
                                                </span>
                                            @endif
                                        </div>
                                    @else
                                        <span style="font-style:italic; color: var(--pln-gray); display: flex; align-items: center; gap: 8px;">
                                            <i class="fas fa-ban" style="color: var(--pln-danger);"></i>
                                            Tidak ada catatan
                                        </span>
                                    @endif
                                </td>

                                <!-- Aksi Column -->
                                <td>
                                    <div class="action-group">
                                        <a href="{{ route('pekerjaan.edit', $p->id) }}" class="edit-btn" data-tooltip="Edit pekerjaan">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>

                                        <form action="{{ route('pekerjaan.destroy', $p->id) }}" method="POST" class="delete-form"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus pekerjaan ini? Tindakan ini tidak dapat dibatalkan.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="delete-btn" data-tooltip="Hapus pekerjaan">
                                                <i class="fas fa-trash-alt"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-clipboard-list"></i>
                <h3>Belum Ada Pekerjaan</h3>
                <p>User ini belum memiliki pekerjaan yang ditugaskan.</p>
                <a href="{{ route('admin.user.index') }}" class="back-btn" style="display: inline-flex;">
                    <i class="fas fa-arrow-left"></i> Kembali ke Daftar User
                </a>
            </div>
        @endif
    </div>
</body>

</html>
