<x-layout>
    <header class="py-8 md:py-12">
        <h1 class="text-3xl font-bold">Ideas</h1>
        <p class="text-muted-foreground text-sm mt-2">Capture your thoughts. Make a plan.</p>


        <x-card x-data @click="$dispatch('open-modal', 'create-idea')" is="button" data-test="button-create-idea"
            class="mt-10 w-full cursor-pointer h-32 text-left">
            <p>What is the Idea?</p>
        </x-card>

    </header>

    <div>
        <a href="ideas" class="btn {{ request('status') == '' ? '' : 'btn-outlined' }} rounded-xl">All <span
                class="text-xs pl-3">{{ $statusCount->get('all') }}</span></a>
        @foreach ($ideaStatus as $status)
            <a href="ideas?status={{ $status->value }}"
                class="btn {{ request('status') == $status->value ? '' : 'btn-outlined' }} rounded-xl">
                {{ $status->label() }} <span class="text-xs pl-3">{{ $statusCount->get($status->value) }}</span>
            </a>
        @endforeach
    </div>

    <div class="mt-10 text-muted-foreground">
        <div class="grid md:grid-cols-2 gap-6">
            @forelse($ideas as $idea)
                <x-card href="{{ route('ideas.show', $idea->id) }}">
                    <h3 class="text-foreground text-lg">{{ $idea->title }}</h3>
                    <div class="mt-1">
                        <x-idea.status-label status="{{ $idea->status }}">
                            {{ $idea->status->label() }}
                        </x-idea.status-label>
                    </div>

                    <div class="mt-5 line-clamp-3">{{ $idea->description }}</div>

                    <div class="mt-4">
                        {{ $idea->created_at->diffForHumans() }}
                    </div>
                </x-card>
            @empty
                <x-card>
                    <p>No ideas at this time.</p>
                </x-card>
            @endforelse
        </div>
    </div>

    <x-modal name="create-idea" title="New Idea">
        <form x-data="{
            status: 'pending',
            newLink: '',
            links: []
        }" x-ref="form"
            @close-modal.window="
                    status = 'pending';
                    $refs.form.reset();
            "
            method="POST" action="{{ route('ideas.store') }}" autofocus>
            @csrf

            <div class="space-y-6">
                <x-form.field label="Title" name="title" placeholder="Enter a Title" autofocus required />

                <div class="space-y-2">
                    <label for="status" class="label">Status</label>
                    @foreach (App\IdeaStatus::cases() as $status)
                        <button type="button" @click="status = @js($status->value)" class="btn flex-1 h-10"
                            :class="status === @js($status->value) ? '' : 'btn-outlined'"
                            data-test="button-status-{{ $status->value }}">{{ $status->label() }}</button>
                    @endforeach
                    <input type="hidden" name="status" x-model="status">
                    <x-form.error name="status" />
                </div>

                <x-form.field label="Description" name="description" type="textarea"
                    placeholder="Enter a description" />

                <div>
                    <fieldset class="space-y-3">
                        <legend class="label">Links</legend>



                        <div class="flex gap-x-2 items-center">
                            <input x-model="newLink" data-test="new-link-input" type="url" id="nav-link" placeholder="http://example.com"
                                autocomplete="url" class="input flex-1" spellcheck="false">

                            <button type="button" data-test="new-link-button" @click="links.push(newLink.trim()); newLink = ''"
                                :disabled="newLink.trim().length === 0">
                                <x-icons.close class="rotate-45" />
                            </button>
                        </div>

                        <template x-for="(link, index) in links">
                            <div class="flex gap-x-2 items-center">
                                <input class="input" name="links[]" x-model="link" />
                                <button type="button" @click="links.splice(index,1)" class="form-muted-icon">
                                    <x-icons.close />
                                </button>
                            </div>
                        </template>
                    </fieldset>
                </div>

                <div class="flex justify-end gap-x-5">
                    <button type="button" @click="$dispatch('close-modal')">Cancel</button>
                    <button type="submit" class="btn" data-test="button-submit">Create</button>
                </div>
            </div>


        </form>
    </x-modal>

</x-layout>
