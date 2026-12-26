@if(isset($faqItems) && $faqItems->isNotEmpty())
    @php
        $faqId = $faqId ?? 'faq';
        $faqTitle = $faqTitle ?? __('a.faq_title');
        $faqHeadingId = $faqId . '-heading';
    @endphp

    <section class="faq-block" id="{{ $faqId }}" aria-labelledby="{{ $faqHeadingId }}">
        <h2 class="faq-block__title" id="{{ $faqHeadingId }}">{{ $faqTitle }}</h2>

        <div class="faq-block__list">
            @foreach($faqItems as $faq)
                @php
                    $faqAnswerId = $faqId . '-answer-' . $loop->index;
                    $faqQuestionId = $faqId . '-question-' . $loop->index;
                    $isOpen = $loop->first;
                @endphp

                <article class="faq-block__item {{ $isOpen ? 'faq-block__item--open' : '' }}">
                    <h3 class="faq-block__question" id="{{ $faqQuestionId }}">
                        <button
                            type="button"
                            class="faq-block__button"
                            aria-expanded="{{ $isOpen ? 'true' : 'false' }}"
                            aria-controls="{{ $faqAnswerId }}">
                            <span>{{ $faq->question_text }}</span>
                            <span class="faq-block__icon" aria-hidden="true"></span>
                        </button>
                    </h3>

                    <div
                        id="{{ $faqAnswerId }}"
                        class="faq-block__answer"
                        role="region"
                        aria-labelledby="{{ $faqQuestionId }}"
                        aria-hidden="{{ $isOpen ? 'false' : 'true' }}"
                        style="{{ $isOpen ? '' : 'display: none;' }}">
                        {!! $faq->answer_html !!}
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endif
