<x-filament-panels::page>
    @php
        $announcements = $this->announcements;
    @endphp
    <style>
        body {
            background: white;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        .topbar {
            font-weight: 400;
            font-size: 16px;
            color: #7a7a7a;
            border-bottom: 1px solid #e6e6e6;
            padding: 6px 12px;
        }

        .card-custom {
            border: none;
            /* remove filament border */
            border-radius: 6px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
            background: #fff;
        }

        .card-body-custom {
            padding: 1.5rem;
            display: flex;
            align-items: center;
            /* vertically center text with image */
            gap: 1.5rem;
            /* space between image and text */
        }

        .card-body-custom img {
            flex-shrink: 0;
            /* prevent image from shrinking */
        }

        .card-body-custom .quote-content {
            flex: 1;
            /* let text take remaining space */
        }

        /* Announcement border top color */
        .card-announcement {
            border-top: 3px solid #4dc3ff;
        }

        /* Custom header */
        .card-header-custom {
            font-weight: 600;
            font-size: 16px;
            color: #4dc3ff;
            padding: 0.75rem 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: #f9fcff;
            border-bottom: 1px solid #eee;
        }

        .card-header-custom i {
            font-size: 18px;
        }

        .card-announcement .card-header-custom {
            color: #4dc3ff;
            border-color: #4dc3ff;
        }

        .card-pending {
            border-color: #f76c57;
        }

        .card-pending .card-header-custom {
            color: #f76c57;
            border-color: #f76c57;
        }

        .card-body-custom {
            padding: 1.5rem;
        }

        .quote-title {
            font-weight: 700;
            font-size: 28px;
            color: #f76c57;
            margin-bottom: 0.5rem;
            text-align: center;
        }

        .quote-text {
            font-weight: 500;
            font-size: 18px;
            font-style: italic;
            color: #333;
            line-height: 1.6;
            text-align: center;
        }

        @media (max-width: 575.98px) {
            .stat-card {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }

            .stat-left {
                gap: 0.5rem;
            }
        }

        /* Replies Section */
        .replies-wrapper {
            margin-left: 1rem;
            /* ml-4 */
            border-left: 2px solid #ddd;
            /* border-l */
            padding-left: 0.75rem;
            /* pl-3 */
        }

        .reply-item {
            font-size: 14px;
            /* text-sm */
            margin-bottom: 0.5rem;
            /* space-y-2 */
        }

        .reply-author {
            font-weight: 600;
            /* font-semibold */
        }

        /* Reply Form */
        .reply-form {
            margin: 1rem;
            /* mt-3 */
            padding: 1rem
        }

        .reply-textarea {
            width: 100%;
            /* w-full */
            border: 1px solid #ddd;
            /* border */
            border-radius: 6px;
            /* rounded */
            padding: 0.5rem;
            /* p-2 */
            font-size: 14px;
            /* text-sm */
            resize: vertical;
            min-height: 80px;
        }

        .reply-error {
            color: #e3342f;
            /* text-red-500 */
            font-size: 12px;
            /* text-xs */
            display: block;
            margin-top: 0.25rem;
        }

        /* Comment Button */
        .reply-button {
            margin-top: 0.5rem;
            /* mt-2 */
            padding: 0.4rem 0.75rem;
            /* px-3 py-1 */
            background-color: #2563eb;
            /* bg-blue-600 */
            color: #fff;
            /* text-white */
            font-size: 14px;
            /* text-sm */
            border: none;
            border-radius: 4px;
            /* rounded */
            cursor: pointer;
            transition: background 0.2s ease-in-out;
        }

        .reply-button:hover {
            background-color: #1e40af;
            /* hover:bg-blue-700 */
        }
    </style>

    @if ($announcements->count())
        <div class="row mt-3 stat-row">
            @foreach ($announcements as $announcement)
                <div class="col-12 col-lg-8 mb-4">
                    <div class="card-custom card-announcement">
                        <div class="card-header-custom">
                            <i class="fas fa-list-alt"></i>
                            {{ $announcement->title }}
                        </div>
                        <div class="card-body-custom">
                            @if ($announcement->image)
                                <img src="{{ asset('storage/' . $announcement->image) }}"
                                    class="img-fluid rounded shadow-sm" width="260" alt="{{ $announcement->title }}" />
                            @endif
                            <div class="quote-content">
                                <div class="quote-title">{{ $announcement->title }}</div>
                                <hr />
                                <div class="quote-text">
                                    {!! $announcement->announcement_message !!}
                                </div>
                            </div>
                        </div>

                        {{-- Existing Replies --}}
                        <div class="replies-wrapper">
                            @foreach ($announcement->replies as $reply)
                                <div class="reply-item">
                                    <span class="reply-author">
                                        {{ optional($reply->user)->name ?? 'Deleted User' }}
                                    </span>:

                                    {{ $reply->reply }}
                                </div>
                            @endforeach
                        </div>

                        {{-- Reply Form --}}
                        <div class="reply-form">
                            <textarea wire:model.defer="formData.reply.{{ $announcement->id }}" class="reply-textarea"
                                placeholder="Add your Comment..."></textarea>

                            @error("formData.reply.$announcement->id")
                                <span class="reply-error">{{ $message }}</span>
                            @enderror

                            <button wire:click="saveReply({{ $announcement->id }})" type="button" class="reply-button">
                                Comment
                            </button>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p>No announcements available.</p>
    @endif

</x-filament-panels::page>
