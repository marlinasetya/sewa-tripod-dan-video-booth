@props(['activities'])

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="bg-gradient-to-r from-teal-500 to-teal-600 px-6 py-4">
        <h3 class="text-lg font-bold text-white">📜 Riwayat Aktivitas ({{ $activities->count() }})</h3>
    </div>

    @if($activities->isEmpty())
        <div class="p-8 text-center">
            <p class="text-2xl mb-2">📭</p>
            <p class="text-gray-500 font-semibold">Belum ada aktivitas</p>
        </div>
    @else
        <div class="p-6">
            <div class="space-y-4">
                @foreach($activities as $activity)
                    <div class="flex items-start space-x-4 pb-4 border-b last:border-b-0">
                        <div class="text-2xl flex-shrink-0">
                            {{ $activity->icon }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between">
                                <p class="font-semibold text-gray-900">
                                    {{ $activity->action_label }}
                                </p>
                                <span class="text-xs text-gray-500">
                                    {{ $activity->created_at->diffForHumans() }}
                                </span>
                            </div>
                            <p class="text-sm text-gray-600 mt-1">
                                {{ $activity->description }}
                            </p>
                            @if($activity->user)
                                <p class="text-xs text-gray-500 mt-1">
                                    👤 Oleh: {{ $activity->user->name }}
                                </p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
