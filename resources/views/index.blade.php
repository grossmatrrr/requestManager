@extends('layouts.app')


@section('body')

    <style>
        .inventory-list {
            width: 75%;
        }

        @media (max-width: 576px) {
            .inventory-list {
                width: 100%;
                padding-left: 1rem;
                padding-right: 1rem;
            }

            .inventory-row {
                margin-bottom: 1.25rem !important;
            }

            .inventory-row .form-field {
                flex-direction: column;
                align-items: stretch !important;
                gap: .5rem;
            }

            .inventory-row .input-group {
                display: flex;
                flex-direction: column;
                align-items: stretch;
                gap: .5rem;
            }

            .inventory-row .input-group-text,
            .inventory-row .form-control,
            .inventory-row .input-group-btn {
                width: 100% !important;
                min-width: 0;
                border-radius: .375rem !important;
            }

            .inventory-row .input-group-text {
                justify-content: flex-start !important;
                overflow-wrap: anywhere;
            }
        }
    </style>

    <div class="tab-content container inventory-list mx-auto justify-content-center" style="margin-top:4rem; padding-bottom: 1.5rem;" id="myTabContent">

        <!-- GET -->
        <div class="tab-pane {{ !$errors->any() || session('edit_id') ? 'show active' : '' }}" id="get-tab-pane" role="tabpanel" aria-labelledby="get-tab" tabindex="0">

            <div class="d-flex flex-column gap-3">

                @if (empty($item))
                    <p class="form-field text-center p-5 fw-bold rounded border border-1 d-inline">No items available at this time. <button type="button" class="btn btn-link p-0 mb-0 fw-bold" onclick="document.getElementById('post-tab').click()">Add Items Here</button> to restock!</p>
                @else

                    @foreach ($item as $record)

                        <div class="inventory-row d-flex align-items-center gap-5 mb-5 {{ (string) session('edit_id') === (string) $record->id ? 'd-none' : '' }}" id="item-row-{{ $record->id }}">
                            <div class="form-field flex-grow-1 d-flex align-items-center gap-5">
                                <div class="input-group flex-grow-1">
                                    <span class="input-group-text justify-content-center" style="width:25vw;">{{ ucwords($record->item) ?? '' }}</span>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="inputGroupField"
                                        placeholder="username"
                                        style="line-height: 2.5rem;width:25vw"
                                        value="{{ $record->price ?? '' }}"
                                        disabled
                                    >
                                </div>
                                <button form="delete-{{ $record->id }}" class="btn-outline btn-lg justify-content-center input-group-btn fw-bold" style="background: red;" type="submit" onclick="return confirm('Are you sure you want to delete {{ ucwords($record->item) ?? '' }}? If you proceed, changes cant be undone')">Delete</button>
                                <button type="button" class="btn-outline btn-lg justify-content-center input-group-btn edit-item-button fw-bold" style="background:goldenrod;" data-edit-target="edit-form-{{ $record->id }}">Edit</button>
                            </div>
                        </div>


                        <!-- PUT -->
                        <div class="edit-item-form {{ (string) session('edit_id') === (string) $record->id ? '' : 'd-none' }}" id="edit-form-{{ $record->id }}">
                            <form method="post" action="update={{ $record->id }}">
                                @csrf
                                @method('PUT')
                                <div class="form-field" style="margin-bottom: 2rem;">
                                    <div class="input-group">
                                        <span class="input-group-text justify-content-center fw-bold" style="color:goldenrod;width:10vw;">Item</span>
                                        <input name="item" type="text" class="form-control" placeholder="Add item to store" style="line-height: 2.5rem;" value="{{ old('item', $record->item) }}" autocomplete="{{ old('item', $record->item) }}">
                                    </div>
                                    <small class="form-text" style="color: {{ $errors->first('item') ? 'red' : 'white' }}; font-weight: 500;">{{ $errors->first('item') ?: 'Item Description' }}</small>
                                </div>

                                <div class="form-field" role="tabpanel">
                                    <div class="input-group">
                                        <span class="input-group-text justify-content-center" style="color:goldenrod;width:10vw">Price</span>
                                        <input name="price" type="text" class="form-control" placeholder="Price" style="line-height: 2.5rem;" value="{{ old('price', $record->price) }}">
                                    </div>
                                    <small class="form-text" style="color:{{ $errors->first('price') ? 'red' : 'white' }};font-weight:500">{{ $errors->first('price') ?: 'Amount in naira (₦)' }}</small>
                                </div>

                                <div class="mt-5 mx-auto d-flex gap-5 justify-content-center">
                                    <button type="submit" class="btn-outline btn-lg rounded-5 fw-bold px-5 theme-primary">Update Item</button>
                                    <button type="button" onclick="window.location.href='{{ route('home') }}'" class="text-decoration-none btn-outline btn-lg theme-warning fw-bold text-white">Cancel</button>
                                </div>
                            </form>
                        </div>

                        <form method="post" action="{{ $record->id }}" id="delete-{{ $record->id }}">
                            @csrf
                            @method('DELETE')
                        </form>
                    @endforeach

                @endif

            </div>

        </div>

        <!-- POST -->
        <div class="tab-pane {{ $errors->any() && !session('edit_id') ? 'show active' : '' }}" id="post-tab-pane" role="tabpanel" aria-labelledby="post-tab" tabindex="0">

            <form method="post" action="{{ route('create') }}">
                @csrf

                <div class="form-field" style="margin-bottom: 2rem;">
                    <div class="input-group">
                        <span class="input-group-text justify-content-center fw-bold" style="color:goldenrod;width:10vw;">Item</span>
                        <input
                            name="item"
                            type="text"
                            class="form-control"
                            id="inputGroupField"
                            placeholder="Add item to store"
                            style="line-height: 2.5rem;"
                            value="{{ old('item') ?? '' }}"
                            autocomplete="{{ old('item') }}"
                        >
                    </div>
                    <small class="form-text" style="color: {{ $errors->first('item') ? 'red' : 'white' }}; font-weight: 500;">
                        {{ $errors->first('item') ?: 'Item Description' }}
                    </small>

                </div>

                <div class="form-field" role="tabpanel">
                    <div class="input-group">
                        <span class="input-group-text justify-content-center" style="color:goldenrod;width:10vw">Price</span>
                        <input
                            name="price"
                            type="text"
                            class="form-control"
                            id="inputGroupField"
                            placeholder="Price"
                            style="line-height: 2.5rem;"
                            value="{{ old('price') ?? '' }}"
                            autocomplete="{{ old('item') }}"
                        >
                    </div>
                    <small class="form-text" style="color:{{ $errors->first('price') ? 'red' : 'white' }};font-weight:500">
                        {{ $errors->first('price') ?: 'Amount in naira (₦)' }}
                    </small>

                </div>

                <div class="mt-5 mx-auto" style="width: 25vw;">
                    <button type="submit" class="btn-solid rounded-5 fw-bold px-5 w-100" style="background: blue">Add Item</button>
                </div>

            </form>

        </div>

    </div>

    <script>
        document.querySelectorAll('.edit-item-button').forEach((button) => {
            button.addEventListener('click', () => {
                document.querySelectorAll('.edit-item-form').forEach((form) => form.classList.add('d-none'));
                document.querySelectorAll('.inventory-row').forEach((row) => row.classList.add('d-none'));

                document.getElementById(button.dataset.editTarget).classList.remove('d-none');
            });
        });
    </script>

    <!-- alert -->
    @if (session('success') || session('error'))
        <style>
            @keyframes alert-slide-in {
                from { transform: translate(120%, 120%); }
                to { transform: translate(0, 0); }
            }

            #status-alert {
                position: fixed;
                right: 1rem;
                bottom: 1rem;
                z-index: 1050;
                width: min(25rem, calc(100vw - 2rem));
                animation: alert-slide-in 500ms ease-out both;
                text-align: center;
                overflow: hidden;
            }

            #status-alert p {
                margin: 0;
            }

            #status-alert .alert-progress {
                position: absolute;
                right: 0;
                bottom: 0;
                left: 0;
                width: 0;
                height: 4px;
                background: currentColor;
            }
        </style>

        <div id="status-alert" style="color:{{ session('error') ? 'red' : 'goldenrod' }}" class="alert border border-1 p-5" role="alert" aria-live="assertive">
            <p class="w-100 fw-semibold">
                {{ session('error') ?? session('success') }}
            </p>
            <div class="alert-progress" aria-hidden="true"></div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/gsap@3.14.2/dist/gsap.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/gsap@3.14.2/dist/ScrollTrigger.min.js"></script>
        <script>
            gsap.registerPlugin(ScrollTrigger);

            const statusAlert = document.getElementById('status-alert');

            ScrollTrigger.create({
                trigger: statusAlert,
                start: 'top bottom',
                once: true,
                onEnter: () => {
                    gsap.to(statusAlert.querySelector('.alert-progress'), {
                        width: '100%',
                        duration: 7,
                        ease: 'none',
                    });

                    gsap.to(statusAlert, {
                        delay: 6.5,
                        duration: 0.5,
                        opacity: 0,
                        ease: 'none',
                        onComplete: () => gsap.set(statusAlert, { zIndex: -1 }),
                    });
                },
            });
        </script>
    @endif

@endsection
