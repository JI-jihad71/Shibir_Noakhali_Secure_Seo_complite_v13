<section class="space-y-4">
    <div class="border-b border-rose-100 pb-4">
        <div class="flex items-center gap-2 mb-1">
            <div class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center font-bold">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
            </div>
            <h2 class="font-display text-lg font-bold text-rose-700">অ্যাকাউন্ট মুছে ফেলুন (Delete Account)</h2>
        </div>
        <p class="text-xs text-neutral-2">
            একবার আপনার অ্যাকাউন্টটি মুছে ফেলা হলে, এর সাথে যুক্ত সমস্ত ডেটা এবং অ্যাক্সেস স্থায়ীভাবে বাতিল হয়ে যাবে।
        </p>
    </div>

    <div class="p-4 bg-rose-50/50 border border-rose-200 rounded-xl space-y-3">
        <div class="text-xs text-rose-900 leading-relaxed">
            <strong>সতর্কতা:</strong> অ্যাকাউন্ট ডিলিট করার আগে নিশ্চিত হোন যে আপনার কোনো প্রয়োজনীয় ডাটা সংরক্ষিত আছে। এই প্রক্রিয়াটি অপরিবর্তনীয়।
        </div>

        <button
            type="button"
            x-data=""
            x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
            class="inline-flex items-center gap-2 px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl transition-all shadow-sm shadow-rose-600/10"
        >
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
            </svg>
            <span>অ্যাকাউন্ট ডিলিট করুন (Delete Account)</span>
        </button>
    </div>

    <!-- Confirmation Modal -->
    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6 space-y-4">
            @csrf
            @method('delete')

            <div class="flex items-center gap-3 border-b border-surface pb-3">
                <div class="w-10 h-10 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="font-display text-lg font-bold text-info">আপনি কি নিশ্চিতভাবে অ্যাকাউন্ট মুছে ফেলতে চান?</h3>
                    <p class="text-xs text-neutral-2">এই ক্রিয়াকলাপটি অপরিবর্তনীয় এবং স্থায়ী।</p>
                </div>
            </div>

            <p class="text-xs text-neutral-2 leading-relaxed">
                অ্যাকাউন্ট মুছে ফেলার সত্যতা নিশ্চিত করতে অনুগ্রহ করে আপনার অ্যাকাউন্টের বর্তমান পাসওয়ার্ডটি প্রদান করুন।
            </p>

            <div class="space-y-1.5">
                <label for="password" class="block text-xs font-bold text-info uppercase tracking-wider">
                    পাসওয়ার্ড (Password)
                </label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    placeholder="বর্তমান পাসওয়ার্ড লিখুন"
                    class="w-full px-3.5 py-2.5 text-sm bg-neutral-1/30 border border-neutral-2/30 rounded-xl text-info focus:bg-white focus:border-rose-500 focus:ring-2 focus:ring-rose-500/10 outline-none transition-all"
                />
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-1" />
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-surface">
                <button
                    type="button"
                    x-on:click="$dispatch('close')"
                    class="px-4 py-2 text-xs font-bold text-neutral-2 hover:bg-surface rounded-xl transition-colors"
                >
                    বাতিল (Cancel)
                </button>

                <button
                    type="submit"
                    class="px-5 py-2 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl transition-all shadow-sm"
                >
                    হ্যাঁ, অ্যাকাউন্ট মুছে ফেলুন
                </button>
            </div>
        </form>
    </x-modal>
</section>
