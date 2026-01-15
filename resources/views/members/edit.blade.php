<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 leading-tight">
            {{ __('Edit Member') }}: <span class="text-sky-500">{{ $member->name }}</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl shadow-slate-200/60 rounded-2xl border border-slate-100 p-8">

                <form action="{{ route('members.update', $member->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                        <div class="md:col-span-2">
                            <h3
                                class="text-lg font-bold text-sky-500 border-b border-sky-100 pb-2 mb-4 uppercase tracking-wider text-xs">
                                Edit Personal Info</h3>
                        </div>

                        <div>
                            <x-input-label for="name" :value="__('Full Name')" class="text-slate-600 font-semibold" />
                            <input id="name" type="text" name="name" value="{{ $member->name }}"
                                class="block mt-2 w-full border-slate-200 rounded-xl shadow-sm focus:border-sky-500 focus:ring-sky-500 transition duration-150 ease-in-out placeholder-slate-400"
                                required />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="phone" :value="__('Phone Number')"
                                class="text-slate-600 font-semibold" />
                            <input id="phone" type="text" name="phone" value="{{ $member->phone }}"
                                class="block mt-2 w-full border-slate-200 rounded-xl shadow-sm focus:border-sky-500 focus:ring-sky-500 transition duration-150 ease-in-out placeholder-slate-400"
                                required />
                            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="email" :value="__('Email Address')"
                                class="text-slate-600 font-semibold" />
                            <input id="email" type="email" name="email" value="{{ $member->email }}"
                                class="block mt-2 w-full border-slate-200 rounded-xl shadow-sm focus:border-sky-500 focus:ring-sky-500 transition duration-150 ease-in-out placeholder-slate-400" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div class="md:col-span-2 mt-4">
                            <h3
                                class="text-lg font-bold text-sky-500 border-b border-sky-100 pb-2 mb-4 uppercase tracking-wider text-xs">
                                Edit Subscription</h3>
                        </div>

                        <div>
                            <x-input-label for="plan_id" :value="__('Membership Plan')"
                                class="text-slate-600 font-semibold" />
                            <select id="plan_id" name="plan_id"
                                class="block mt-2 w-full border-slate-200 rounded-xl shadow-sm focus:border-sky-500 focus:ring-sky-500 transition duration-150 ease-in-out text-slate-700 h-11">
                                @foreach($plans as $plan)
                                    <option value="{{ $plan->id }}" {{ $member->lastSubscription && $member->lastSubscription->plan_id == $plan->id ? 'selected' : '' }}>
                                        {{ $plan->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <x-input-label for="status" :value="__('Subscription Status')"
                                class="text-slate-600 font-semibold" />
                            <select id="status" name="status"
                                class="block mt-2 w-full border-slate-200 rounded-xl shadow-sm focus:border-sky-500 focus:ring-sky-500 transition duration-150 ease-in-out text-slate-700 h-11">
                                <option value="active" {{ $member->lastSubscription && $member->lastSubscription->status == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="cancelled" {{ $member->lastSubscription && $member->lastSubscription->status == 'cancelled' ? 'selected' : '' }}>Cancelled
                                </option>
                                <option value="expired" {{ $member->lastSubscription && $member->lastSubscription->status == 'expired' ? 'selected' : '' }}>Expired</option>
                            </select>
                        </div>

                    </div>

                    <div class="mt-10 flex justify-end gap-4 border-t border-slate-100 pt-6">
                        <a href="{{ route('members.index') }}"
                            class="px-5 py-2.5 rounded-full text-slate-500 font-semibold hover:bg-slate-50 hover:text-slate-700 transition">Cancel</a>
                        <button type="submit"
                            class="inline-flex items-center px-6 py-2.5 bg-sky-500 border border-transparent rounded-full font-bold text-sm text-white uppercase tracking-widest hover:bg-sky-600 active:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-lg shadow-sky-200">
                            Update Member
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>