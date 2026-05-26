@php $dir = $trend['direction'] ?? 'neutral'; @endphp
@if($dir === 'up')
    <small class="stat-trend up">
        <i class="bi bi-arrow-up"></i> {{ $trend['label'] }}
    </small>
@elseif($dir === 'down')
    <small class="stat-trend down">
        <i class="bi bi-arrow-down"></i> {{ $trend['label'] }}
    </small>
@else
    <small class="stat-trend" style="color:#6c757d;">
        <i class="bi bi-dash"></i> {{ $trend['label'] }}
    </small>
@endif
