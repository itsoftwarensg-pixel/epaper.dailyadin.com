@section('title', 'Create Paper | ePaper')

<x-app-layout>
    <div class="py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-xl bg-clip-border">
                <div class="p-6">
                    <div class="mb-6">
                        <section>
                            <header>
                                <h2 class="text-lg font-medium text-gray-900">
                                    {{ __('Create Paper') }}
                                </h2>

                                <p class="mt-1 text-sm text-gray-600">
                                    {{ __('Create a new paper.') }}
                                </p>
                            </header>

                            <form class="mt-6 space-y-6" method="post" action="{{route('papers.store')}}">
                                @csrf

                                <div>
                                    <x-input-label for="date" :required="true" :value="__('Date')"/>
                                    <x-text-input class="block w-fit min-w-64 mt-2" id="date" required name="date" type="date" max="{{now()->addDay()->format('Y-m-d')}}" :value="old('date')"/>
                                    <x-input-error :messages="$errors->get('date')" class="mt-2"/>
                                </div>

                                <div>
                                    <x-input-label for="edition_id" :required="true" :value="__('Edition')"/>
                                    <x-select name="edition_id" id="edition_id" class="block !w-fit min-w-64 mt-2" required>
                                        @foreach($editions as $edition)
                                            <option value="{{ $edition->id }}" {{ $edition->id == old('edition_id') ? 'selected' : ''  }}>{{ $edition->name }}</option>
                                        @endforeach
                                    </x-select>
                                    <x-input-error :messages="$errors->get('edition_id')" class="mt-2"/>
                                </div>

                                <div class="flex items-center gap-4">
                                    <x-primary-button type="submit">{{ __('Save') }}</x-primary-button>
                                </div>
                            </form>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
