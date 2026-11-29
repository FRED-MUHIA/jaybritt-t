@extends('layouts.admin')

@section('content')
<div class="site-content-admin">
    <div class="page-header">
        <div><span class="eyebrow">JAYBRITT SAFARIS</span><h1>Website content</h1><p>Edit the words and images guests see on your safari website. Upload header and footer logos in <a href="#content-group-header">Header &amp; navigation</a>, or use a section link to jump to a page.</p></div>
        <a class="btn btn-light" href="{{ route('home') }}" target="_blank" rel="noopener">View website ↗</a>
    </div>

    @if($errors->any())<div class="alert" role="alert">Please review the fields marked below. {{ $errors->first() }}</div>@endif

    <nav class="content-section-nav" aria-label="Website content sections">
        <span>Jump to</span>
        <a href="#content-group-header">Header &amp; logos</a>
        @foreach($groups as $group => $fields)
            <a href="#content-group-{{ Str::slug($group) }}">{{ $group }}</a>
        @endforeach
        <a href="#packages-editor">Safari packages</a>
        <a href="#transfer-packages-editor">Airport transfer packages</a>
    </nav>

    <form method="post" action="{{ route('admin.content.update') }}" class="site-content-form" enctype="multipart/form-data">
        @csrf @method('PUT')
        @foreach($groups as $group => $fields)
            <section class="content-panel" id="content-group-{{ Str::slug($group) }}">
                <div class="content-panel-heading"><div><span class="eyebrow">Website page</span><h2>{{ $group }}</h2></div><span>{{ count($fields) }} fields</span></div>
                <div class="content-fields">
                    @foreach($fields as $key => $field)
                        <div class="content-field {{ ($field['type'] ?? '') === 'textarea' ? 'content-field-wide' : '' }}">
                            <label for="content-{{ $key }}">{{ $field['label'] }}</label>
                            @if(($field['type'] ?? '') === 'textarea')
                                <textarea id="content-{{ $key }}" name="content[{{ $key }}]" rows="4">{{ old('content.'.$key, $values[$key] ?? '') }}</textarea>
                            @elseif(($field['type'] ?? '') === 'image')
                                <input id="content-{{ $key }}" type="text" name="content[{{ $key }}]" value="{{ old('content.'.$key, $values[$key] ?? '') }}" placeholder="Paste an image URL or leave this for your upload">
                                <small>Or choose an image from your device. Uploading a file replaces the URL above.</small>
                                @if(!empty($field['help']))<small>{{ $field['help'] }}</small>@endif
                                <input id="content-image-{{ $key }}" type="file" name="content_images[{{ $key }}]" accept="image/*">
                                @if(!empty($values[$key]))<img class="content-image-preview" src="{{ $values[$key] }}" alt="Current {{ strtolower($field['label']) }}">@endif
                            @elseif(($field['type'] ?? '') === 'url')
                                <input id="content-{{ $key }}" type="url" name="content[{{ $key }}]" value="{{ old('content.'.$key, $values[$key] ?? '') }}" placeholder="https://">
                                <small>Paste the full public profile link. The button appears in the website footer after you save.</small>
                            @else
                                <input id="content-{{ $key }}" type="text" name="content[{{ $key }}]" value="{{ old('content.'.$key, $values[$key] ?? '') }}">
                            @endif
                            @error('content_images.'.$key)<small class="field-error">{{ $message }}</small>@enderror
                            @error('content.'.$key)<small class="field-error">{{ $message }}</small>@enderror
                        </div>
                    @endforeach
                </div>
            </section>
        @endforeach

        <section class="content-panel packages-editor" id="packages-editor">
            <div class="content-panel-heading"><div><span class="eyebrow">DESTINATIONS</span><h2>Safari packages</h2><p>These packages appear in the homepage slider, destination listings and package detail pages. Add a new package card to create a package, then give it a unique URL slug.</p></div><span>{{ count($packages) }} packages</span></div>
            <div class="package-editor-grid">
                @foreach(old('packages', $packages->toArray()) as $index => $package)
                    <article class="package-editor-card">
                        <div class="package-editor-title"><span>PACKAGE {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span><strong>{{ $package['title'] ?? 'New safari package' }}</strong><button type="button" class="package-remove" data-remove-package>Remove package</button></div>
                        <div class="content-fields">
                            @foreach(['title'=>'Package title','slug'=>'URL slug (lowercase, hyphens)','region'=>'Destination / region','duration'=>'Duration','tag'=>'Short category label','group'=>'Group size','availability'=>'Availability','price'=>'Price','excerpt'=>'Short description'] as $fieldKey => $label)
                                <div class="content-field {{ $fieldKey === 'excerpt' ? 'content-field-wide' : '' }}"><label for="package-{{ $index }}-{{ $fieldKey }}">{{ $label }}</label><input id="package-{{ $index }}-{{ $fieldKey }}" name="packages[{{ $index }}][{{ $fieldKey }}]" value="{{ $package[$fieldKey] ?? '' }}">@error("packages.$index.$fieldKey")<small class="field-error">{{ $message }}</small>@enderror</div>
                            @endforeach
                            <div class="content-field content-field-wide"><label for="package-{{ $index }}-image">Safari card image URL or path</label><input id="package-{{ $index }}-image" name="packages[{{ $index }}][image]" value="{{ $package['image'] ?? '' }}" placeholder="Paste an image URL or upload below"><small>Choose a file to replace the URL. Uploads appear on the public package card.</small><label for="package-{{ $index }}-card-image">Upload card image</label><input id="package-{{ $index }}-card-image" type="file" name="packages[{{ $index }}][card_image]" accept="image/*">@if(!empty($package['image']))<img class="content-image-preview" src="{{ $package['image'] }}" alt="Current safari package image">@endif @error("packages.$index.image")<small class="field-error">{{ $message }}</small>@enderror @error("packages.$index.card_image")<small class="field-error">{{ $message }}</small>@enderror</div>
                            <div class="content-field content-field-wide"><label for="package-{{ $index }}-highlights">Highlights (one per line)</label><textarea id="package-{{ $index }}-highlights" name="packages[{{ $index }}][highlights_text]" rows="3">{{ $package['highlights_text'] ?? '' }}</textarea></div>
                            <div class="content-field content-field-wide"><label for="package-{{ $index }}-itinerary">Itinerary (one day per line: Day | title | description)</label><textarea id="package-{{ $index }}-itinerary" name="packages[{{ $index }}][itinerary_text]" rows="5">{{ $package['itinerary_text'] ?? '' }}</textarea></div>
                            <div class="content-field content-field-wide"><label for="package-{{ $index }}-gallery">Destination gallery (one image URL | caption per line)</label><textarea id="package-{{ $index }}-gallery" name="packages[{{ $index }}][gallery_text]" rows="4">{{ $package['gallery_text'] ?? '' }}</textarea><small>Or upload at least two gallery images. Uploaded images use the destination as their caption; you can edit captions here after saving.</small><label for="package-{{ $index }}-gallery-images">Upload gallery images</label><input id="package-{{ $index }}-gallery-images" type="file" name="packages[{{ $index }}][gallery_images][]" accept="image/*" multiple>@error("packages.$index.gallery_text")<small class="field-error">{{ $message }}</small>@enderror @error("packages.$index.gallery_images.*")<small class="field-error">{{ $message }}</small>@enderror</div>
                        </div>
                    </article>
                @endforeach
            </div>
            @error('packages')<small class="field-error">{{ $message }}</small>@enderror
            <button type="button" class="btn btn-light add-package-button" data-add-package>Add another package</button>
        </section>
        <section class="content-panel packages-editor" id="transfer-packages-editor">
            <div class="content-panel-heading"><div><span class="eyebrow">AIRPORT TRANSFERS</span><h2>Transfer packages</h2><p>Manage the airport pickup and private transfer options shown on the Airport Transfers page. Add routes, vehicle details, prices and an image for each card.</p></div><span>{{ count($transferPackages) }} packages</span></div>
            <div class="transfer-package-editor-grid">
                @foreach(old('transfer_packages', $transferPackages->toArray()) as $index => $package)
                    <article class="package-editor-card transfer-package-editor-card">
                        <div class="package-editor-title"><span>TRANSFER {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span><strong>{{ $package['title'] ?? 'New transfer package' }}</strong><button type="button" class="package-remove" data-remove-transfer>Remove package</button></div>
                        <div class="content-fields">
                            @foreach(['title'=>'Package title','slug'=>'Unique URL slug','route_label'=>'Route','vehicle'=>'Vehicle type','capacity'=>'Passenger capacity','duration'=>'Journey timing','price'=>'Price or quote text'] as $fieldKey => $label)
                                <div class="content-field"><label for="transfer-{{ $index }}-{{ $fieldKey }}">{{ $label }}</label><input id="transfer-{{ $index }}-{{ $fieldKey }}" name="transfer_packages[{{ $index }}][{{ $fieldKey }}]" value="{{ $package[$fieldKey] ?? '' }}">@error("transfer_packages.$index.$fieldKey")<small class="field-error">{{ $message }}</small>@enderror</div>
                            @endforeach
                            <div class="content-field content-field-wide"><label for="transfer-{{ $index }}-excerpt">Short description</label><textarea id="transfer-{{ $index }}-excerpt" name="transfer_packages[{{ $index }}][excerpt]" rows="3">{{ $package['excerpt'] ?? '' }}</textarea>@error("transfer_packages.$index.excerpt")<small class="field-error">{{ $message }}</small>@enderror</div>
                            <div class="content-field content-field-wide"><label for="transfer-{{ $index }}-image">Card image URL or path</label><input id="transfer-{{ $index }}-image" name="transfer_packages[{{ $index }}][image]" value="{{ $package['image'] ?? '' }}" placeholder="Paste an image URL or upload below"><small>Choose a file to replace the URL. Uploads appear on the public transfer card.</small><label for="transfer-{{ $index }}-card-image">Upload card image</label><input id="transfer-{{ $index }}-card-image" type="file" name="transfer_packages[{{ $index }}][card_image]" accept="image/*">@if(!empty($package['image']))<img class="content-image-preview" src="{{ $package['image'] }}" alt="Current airport transfer image">@endif @error("transfer_packages.$index.image")<small class="field-error">{{ $message }}</small>@enderror @error("transfer_packages.$index.card_image")<small class="field-error">{{ $message }}</small>@enderror</div>
                        </div>
                    </article>
                @endforeach
            </div>
            @error('transfer_packages')<small class="field-error">{{ $message }}</small>@enderror
            <button type="button" class="btn btn-light add-package-button" data-add-transfer>Add transfer package</button>
        </section>
        <div class="content-save-bar"><span>Changes appear on the public website after saving.</span><button class="btn btn-primary">Save all site content</button></div>
    </form>
</div>

<template id="package-template">
    <article class="package-editor-card">
        <div class="package-editor-title"><span>NEW PACKAGE</span><strong>New safari package</strong><button type="button" class="package-remove" data-remove-package>Remove package</button></div>
        <div class="content-fields">
            <div class="content-field"><label>Package title</label><input data-package-field="title"></div><div class="content-field"><label>URL slug (lowercase, hyphens)</label><input data-package-field="slug"></div>
            <div class="content-field"><label>Destination / region</label><input data-package-field="region"></div><div class="content-field"><label>Duration</label><input data-package-field="duration"></div>
            <div class="content-field"><label>Short category label</label><input data-package-field="tag"></div><div class="content-field"><label>Group size</label><input data-package-field="group"></div>
            <div class="content-field"><label>Availability</label><input data-package-field="availability"></div><div class="content-field"><label>Price</label><input data-package-field="price"></div>
            <div class="content-field content-field-wide"><label data-label-for="image">Safari card image URL or path</label><input data-package-field="image" placeholder="Paste an image URL or upload below"><small>Choose a file to use an uploaded image.</small><label data-label-for="card_image">Upload card image</label><input type="file" data-package-field="card_image" accept="image/*"></div><div class="content-field content-field-wide"><label>Short description</label><input data-package-field="excerpt"></div>
            <div class="content-field content-field-wide"><label>Highlights (one per line)</label><textarea data-package-field="highlights_text" rows="3"></textarea></div>
            <div class="content-field content-field-wide"><label>Itinerary (one day per line: Day | title | description)</label><textarea data-package-field="itinerary_text" rows="5"></textarea></div>
            <div class="content-field content-field-wide"><label>Destination gallery (one image URL | caption per line)</label><textarea data-package-field="gallery_text" rows="4"></textarea><small>Or upload at least two gallery images. Their caption defaults to the destination and can be edited after saving.</small><label data-label-for="gallery_images">Upload gallery images</label><input type="file" data-package-field="gallery_images" accept="image/*" multiple></div>
        </div>
    </article>
</template>
<template id="transfer-package-template">
    <article class="package-editor-card transfer-package-editor-card">
        <div class="package-editor-title"><span>NEW TRANSFER</span><strong>New transfer package</strong><button type="button" class="package-remove" data-remove-transfer>Remove package</button></div>
        <div class="content-fields">
            <div class="content-field"><label>Package title</label><input data-transfer-field="title"></div><div class="content-field"><label>Unique URL slug</label><input data-transfer-field="slug"></div>
            <div class="content-field"><label>Route</label><input data-transfer-field="route_label"></div><div class="content-field"><label>Vehicle type</label><input data-transfer-field="vehicle"></div>
            <div class="content-field"><label>Passenger capacity</label><input data-transfer-field="capacity"></div><div class="content-field"><label>Journey timing</label><input data-transfer-field="duration"></div>
            <div class="content-field"><label>Price or quote text</label><input data-transfer-field="price"></div>
            <div class="content-field content-field-wide"><label>Short description</label><textarea data-transfer-field="excerpt" rows="3"></textarea></div>
            <div class="content-field content-field-wide"><label data-transfer-label="image">Card image URL or path</label><input data-transfer-field="image" placeholder="Paste an image URL or upload below"><small>Choose a file to use an uploaded image.</small><label data-transfer-label="card_image">Upload card image</label><input type="file" data-transfer-field="card_image" accept="image/*"></div>
        </div>
    </article>
</template>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const grid = document.querySelector('.package-editor-grid');
    const template = document.querySelector('#package-template');
    const renumberCards = () => grid?.querySelectorAll('.package-editor-card').forEach((card, index) => {
        card.querySelectorAll('input[name^="packages["], textarea[name^="packages["]').forEach((field) => {
            const key = field.name.match(/\]\[([^\]]+)\](?:\[\])?$/)?.[1];
            if (!key) return;
            const oldId = field.id;
            field.name = `packages[${index}][${key}]${field.type === 'file' && field.multiple ? '[]' : ''}`;
            field.id = `package-${index}-${key}`;
            card.querySelector(`label[for="${oldId}"]`)?.setAttribute('for', field.id);
        });
    });
    document.querySelector('[data-add-package]')?.addEventListener('click', () => {
        const index = grid.children.length;
        const card = template.content.firstElementChild.cloneNode(true);
        card.querySelectorAll('[data-package-field]').forEach((field) => {
            const key = field.dataset.packageField;
            field.name = `packages[${index}][${key}]${field.multiple ? '[]' : ''}`;
            field.id = `package-${index}-${key}`;
            const label = card.querySelector(`[data-label-for="${key}"]`) || (field.previousElementSibling?.tagName === 'LABEL' ? field.previousElementSibling : null);
            label?.setAttribute('for', field.id);
        });
        grid.appendChild(card);
        renumberCards();
        card.scrollIntoView({ behavior: 'smooth', block: 'center' });
    });
    grid?.addEventListener('click', (event) => {
        if (event.target.closest('[data-remove-package]')) {
            event.target.closest('.package-editor-card')?.remove();
            renumberCards();
        }
    });

    const transferGrid = document.querySelector('.transfer-package-editor-grid');
    const transferTemplate = document.querySelector('#transfer-package-template');
    const renumberTransfers = () => transferGrid?.querySelectorAll('.transfer-package-editor-card').forEach((card, index) => {
        card.querySelectorAll('input[name^="transfer_packages["], textarea[name^="transfer_packages["]').forEach((field) => {
            const key = field.name.match(/\]\[([^\]]+)\]$/)?.[1];
            if (!key) return;
            const oldId = field.id;
            field.name = `transfer_packages[${index}][${key}]`;
            field.id = `transfer-${index}-${key}`;
            card.querySelector(`label[for="${oldId}"]`)?.setAttribute('for', field.id);
        });
    });
    document.querySelector('[data-add-transfer]')?.addEventListener('click', () => {
        const index = transferGrid.children.length;
        const card = transferTemplate.content.firstElementChild.cloneNode(true);
        card.querySelectorAll('[data-transfer-field]').forEach((field) => {
            const key = field.dataset.transferField;
            field.name = `transfer_packages[${index}][${key}]`;
            field.id = `transfer-${index}-${key}`;
            card.querySelector(`[data-transfer-label="${key}"]`)?.setAttribute('for', field.id);
        });
        transferGrid.appendChild(card);
        renumberTransfers();
        card.scrollIntoView({ behavior: 'smooth', block: 'center' });
    });
    transferGrid?.addEventListener('click', (event) => {
        if (event.target.closest('[data-remove-transfer]')) {
            event.target.closest('.transfer-package-editor-card')?.remove();
            renumberTransfers();
        }
    });
});
</script>
@endsection
