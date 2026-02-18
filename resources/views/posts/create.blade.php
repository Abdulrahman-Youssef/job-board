<x-layout title="create page" page_title="create page title">
    <form method="POST" action="/blogs">
        @CSRF
        <div class="space-y-12">
            <div class="border-b border-white/10 pb-12">
                <h2 class="text-base/7 font-semibold text-white">Create new post</h2>
                <p class="mt-1 text-sm/6 text-gray-400">This information will be displayed publicly so be careful what
                    you share.</p>
                @if ($errors->any())
                    @foreach ($errors->all() as $error)
                        <li class="text-red-500">{{ $error }} </li>
                    @endforeach
                @endif
                <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
                    <div class="sm:col-span-3">
                        <label for="title" class="block text-sm/6 font-medium text-white">Title</label>
                        <div class="mt-2">
                            <input id="title" type="text" name="title" value="{{ old("title") }}" autocomplete="given-name"
                                class="{{ $errors->has('title') ? 'ring-1 ring-red-500' : 'outline-white/10' }} block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white-1 -outline-offset-1  placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6" />
                        </div>
                        {{-- this title is related to the function validate in the post controller
                        if the title dose not meat all the validation it will throw an error unter name title
                        the name that you have put in the validate function as a key--}}
                        @error("title")
                            {{-- the massage is variable related to the @error section --}}
                            <p class="mt-2 text-sm text-red-500 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-3">
                        <label for="author" class="block text-sm/6 font-medium text-white">Author</label>
                        <div class="mt-2">
                            <input id="author" type="text" name="author" value="{{ old("author") }}" autocomplete="family-name"
                                class="{{ $errors->has('author') ? 'ring-1 ring-red-500' : 'outline-white/10'}} block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1  placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6" />
                        </div>
                        @error("author")
                            {{-- the massage is variable related to the @error section --}}
                             <p class="mt-2 text-sm text-red-500 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="col-span-full">
                        <label for="content" class="block text-sm/6 font-medium text-white">Content</label>
                        <div class="mt-2">
                            <textarea id="content" name="content" value rows="3"
                                class="{{ $errors->has('content') ? 'ring-1 ring-red-500' : 'outline-white/10' }} block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6">{{ old("content") }}</textarea>
                        </div>
                        <p class="mt-3 text-sm/6 text-gray-400">Write a few sentences about the subject.</p>
                        @error("content")
                            {{-- the massage is variable related to the @error section --}}
                            <p class="mt-2 text-sm text-red-500 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="sm:col-span-3">
                        <div class="flex gap-3 w-fit">
                            <div class="flex h-6 shrink-0 items-center">
                                <div class="group grid size-4 grid-cols-1">
                                    <input id="published" type="checkbox" name="published" checked
                                        aria-describedby="comments-description"
                                        class="col-start-1 row-start-1 appearance-none rounded-sm border border-white/10 bg-white/5 checked:border-indigo-500 checked:bg-indigo-500 indeterminate:border-indigo-500 indeterminate:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500 disabled:border-white/5 disabled:bg-white/10 disabled:checked:bg-white/10 forced-colors:appearance-auto" />
                                    <svg viewBox="0 0 14 14" fill="none"
                                        class="pointer-events-none col-start-1 row-start-1 size-3.5 self-center justify-self-center stroke-white group-has-disabled:stroke-white/25">
                                        <path d="M3 8L6 11L11 3.5" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" class="opacity-0 group-has-checked:opacity-100" />
                                        <path d="M3 7H11" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round"
                                            class="opacity-0 group-has-indeterminate:opacity-100" />
                                    </svg>
                                </div>
                            </div>
                            <div class="text-sm/6">
                                <label for="published" class="font-medium text-white">Publish</label>
                                <p id="published-c" class="text-gray-400">Get notified when someones posts a
                                    comment on a posting.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-x-6">
            <a href="/blogs" class="text-sm/6 font-semibold text-white">Cancel</a>
            <button type="submit"
                class="rounded-md bg-indigo-500 px-3 py-2 text-sm font-semibold text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Save</button>
        </div>
    </form>
</x-layout>