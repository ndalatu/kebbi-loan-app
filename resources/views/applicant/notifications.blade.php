<x-app-layout title="Notifications">
    <div class="bg-white rounded-xl border border-gray-200 divide-y">
        @forelse($notifications as $note)
            <div class="p-4">
                <div class="font-medium text-sm">{{ $note->title }}</div>
                <div class="text-sm text-gray-500">{{ $note->message }}</div>
                <div class="text-xs text-gray-400 mt-1">{{ $note->created_at->diffForHumans() }}</div>
            </div>
        @empty
            <div class="p-8 text-center text-gray-400 text-sm">No notifications yet.</div>
        @endforelse
    </div>
    <div class="mt-4">{{ $notifications->links() }}</div>
</x-app-layout>
