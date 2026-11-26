<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Hình đại diện') }}
        </h2>

        <p class="mt-1 text-gray-600">
            {{ __("Cập nhật hình đại diện của bạn.") }}
        </p>
    </header>


    <form class="mt-4 space-y-4" method="post" enctype="multipart/form-data" action="{{ route('frontend.profile-photo.store') }}" x-data="{photoPreview: null}">
        @csrf

        <!-- Profile Photo File Input -->
        <input type="file"
            name="photo"
            class="form-input hidden"
            x-ref="photo"
            x-on:change="
                const reader = new FileReader();
                reader.onload = (e) => {
                    photoPreview = e.target.result;
                };
                reader.readAsDataURL($refs.photo.files[0]);
            "
        >

        <!-- Current Profile Photo -->
        <div x-show="! photoPreview">
            <img src="{{ $user->profile_photo_url }}" class="aspect-square object-cover border border-slate-300 rounded p-1 w-40 h-40">
        </div>

        <!-- Photo Preview from file input -->
        <div x-show="photoPreview" x-cloak class="inline-block border border-slate-300 rounded p-1">
            <span class="block w-40 h-40 bg-cover bg-no-repeat bg-center"
                x-bind:style="'background-image: url(\'' + photoPreview + '\');'">
            </span>
        </div>

        <!-- nút bấm chọn hình -->
        <div class="mt-2 space-x-4">
            <a href="#" class="" x-on:click.prevent="$refs.photo.click()">
                {{ __('Chọn hình') }}
            </a>

            <a href="#" x-cloak x-show="photoPreview" type="button" class="text-gray-600"
                @click.prevent="photoPreview = null; $refs.photo.value = null"
            >
                {{ __('Huỷ chọn hình') }}
            </a>
        </div>

        <!-- nút bấm form -->
        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if ($user->profile_photo_path)
                <x-secondary-button type="button" @click.prevent="document.getElementById('form-delete-photo').submit()">
                    {{ __('Xoá hình') }}
                </x-secondary-button>
            @endif

            @if (session('status') === 'profile-photo-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-green-600"
                >{{ __('Saved.') }}</p>
            @endif

        </div>
    </form>

    <form id="form-delete-photo" method="post" action="{{ route('frontend.profile-photo.destroy') }}">
        @csrf
        @method('delete')
    </form>
</section>
