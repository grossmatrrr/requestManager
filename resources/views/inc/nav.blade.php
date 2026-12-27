<ul class="w-100 nav nav-tabs flex-nowrap mt-5" id="myTab" role="tablist">
    <li class="nav-item p-5">
        <span class="navbar-brand fw-bold fs-1 fg-warning" style="font-size: 1.5rem;padding:.5rem 2rem;">
            <img
                src="https://cdn.jsdelivr.net/npm/@thesvg/static@latest/dist/svg/azure-ai-foundry/default.svg"
                alt="AI Foundry"
                width="40"
                height="40"
            />
        </span>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link {{ $errors->any() ? '' : 'active' }}" style="padding:10px 2rem;" id="get-tab" data-bs-toggle="tab" data-bs-target="#get-tab-pane" type="button" role="tab" aria-controls="get-tab-pane" aria-selected="{{ $errors->any() ? 'false' : 'true' }}">HTTP response — GET</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link px-5 {{ $errors->any() ? 'active' : '' }}" style="padding:10px 2rem;" id="post-tab" data-bs-toggle="tab" data-bs-target="#post-tab-pane" type="button" role="tab" aria-controls="post-tab-pane" aria-selected="{{ $errors->any() ? 'true' : 'false' }}">Query Shop — POST</button>
    </li>
    <li class="nav-item ms-auto me-4 d-flex align-items-center flex-shrink-0">
        <button type="button" class="btn-text theme-primary border-0 me-5 position-relative">
            Cart <i class="bi bi-cart"></i> <span class="fw-bold" style="color:goldenrod">₦{{ number_format((float) collect($item ?? [])->sum('price'), 2) }}</span>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill border border-bg theme-danger" style="background:{{ count($item) == 0 ?: 'green' }}">
                {{ count($item) }}
                <span class="visually-hidden">unread messages</span>
            </span>
        </button>
    </li>
</ul>
