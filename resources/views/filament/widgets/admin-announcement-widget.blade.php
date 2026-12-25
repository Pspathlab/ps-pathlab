<x-filament::widget>
    <x-filament::card>
        <h2 class="text-lg font-bold mb-4">Announcements</h2>

        @foreach ($this->getAnnouncements() as $announcement)
            <div class="border-b pb-3 mb-3">
                <h3 class="font-semibold">{{ $announcement->title }}</h3>
                <p class="text-sm text-gray-600">{{ $announcement->message }}</p>

                {{-- Replies (only visible to super admin) --}}
                @if(auth()->user()->hasRole('Super_admin'))
                    <div class="mt-2 pl-3 border-l text-sm space-y-1">
                        @foreach($announcement->replies as $reply)
                            <div>
                                <strong>{{ $reply->user->name }}:</strong> {{ $reply->reply }}
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- Reply form for all logged in users --}}
                <form wire:submit.prevent="submitReply({{ $announcement->id }})" class="mt-2">
                    <x-filament::input.wrapper>
                        <x-filament::input.textarea
                            wire:model.defer="formData.reply.{{ $announcement->id }}"
                            rows="2"
                            placeholder="Write a reply..."
                        />
                    </x-filament::input.wrapper>

                    <x-filament::button type="submit" size="sm" class="mt-2">
                        Reply
                    </x-filament::button>
                </form>
            </div>
        @endforeach
    </x-filament::card>
</x-filament::widget>
