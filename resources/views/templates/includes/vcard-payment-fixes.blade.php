<style>
    .vcard-social-section .grid {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    }

    .vcard-payment-section .grid {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    }

    @media (max-width: 640px) {
        .vcard-social-section .grid,
        .vcard-payment-section .grid {
            grid-template-columns: minmax(0, 1fr) !important;
        }
    }

    .vcard-social-section a,
    .vcard-payment-section a,
    .vcard-payment-section > div,
    .vcard-payment-section .grid > div {
        min-width: 0 !important;
        overflow: hidden;
    }

    .vcard-social-section .truncate,
    .vcard-payment-section .truncate,
    .vcard-social-section p,
    .vcard-payment-section p,
    .break-word,
    .break-all {
        overflow-wrap: anywhere;
        word-break: break-word;
    }

    .vcard-social-section .truncate,
    .vcard-payment-section .truncate {
        overflow: visible !important;
        text-overflow: clip !important;
        white-space: normal !important;
    }

    .vcard-social-section i,
    .vcard-payment-section i,
    .vcard-social-section svg,
    .vcard-payment-section svg {
        flex-shrink: 0;
    }

    .vcard-social-section img,
    .vcard-payment-section img {
        max-width: 100%;
        height: auto;
    }

    .upi_qr {
        cursor: pointer;
        max-width: 100%;
        height: auto;
    }
</style>

<script>
    (function() {
        "use strict";

        var payeeName = @json($business_card_details->title ?? config('app.name'));
        var uploadedStorageBase = @json(url('uploaded-storage'));
        var socialHeading = @json(__('Social Links'));
        var paymentHeadings = [
            @json(__('Payment Options')),
            @json(__('Payments')),
            @json(__('Payment Links'))
        ];

        function normalizeText(value) {
            return (value || '').replace(/\s+/g, ' ').trim().toLowerCase();
        }

        function findSectionContainer(heading) {
            return heading.closest('section, .relative, .py-5, .w-full, div') || heading.parentElement;
        }

        function markTemplateSections() {
            var socialText = normalizeText(socialHeading);
            var paymentTexts = paymentHeadings.map(normalizeText);

            document.querySelectorAll('h1, h2, h3, span, p').forEach(function(heading) {
                var text = normalizeText(heading.textContent);
                var container = findSectionContainer(heading);

                if (!container) {
                    return;
                }

                if (text === socialText || text.indexOf(socialText) !== -1) {
                    container.classList.add('vcard-social-section');
                }

                paymentTexts.forEach(function(paymentText) {
                    if (paymentText && (text === paymentText || text.indexOf(paymentText) !== -1)) {
                        container.classList.add('vcard-payment-section');
                    }
                });
            });
        }

        function normalizeUrl(value) {
            var trimmed = (value || '').trim();

            if (!trimmed || trimmed.indexOf('javascript:') === 0 || trimmed.indexOf('#') === 0) {
                return trimmed;
            }

            if (/^(https?:|mailto:|tel:|upi:|sms:|geo:)/i.test(trimmed)) {
                return trimmed;
            }

            return 'https://' + trimmed.replace(/^\/+/, '');
        }

        function normalizeSocialLinks() {
            document.querySelectorAll('.vcard-social-section a[href]').forEach(function(anchor) {
                anchor.setAttribute('href', normalizeUrl(anchor.getAttribute('href')));
            });
        }

        function storageFallbackUrl(originalUrl) {
            var match = (originalUrl || '').match(/\/storage\/(.+)$/);

            if (!match || !match[1]) {
                return '';
            }

            return uploadedStorageBase.replace(/\/$/, '') + '/' + match[1].replace(/^\/+/, '');
        }

        function addStorageImageFallbacks() {
            document.querySelectorAll('img').forEach(function(image) {
                image.addEventListener('error', function() {
                    var fallback = storageFallbackUrl(image.getAttribute('src'));

                    if (fallback && image.getAttribute('src') !== fallback) {
                        image.setAttribute('src', fallback);
                    }
                }, {
                    once: true
                });
            });

            document.querySelectorAll('[style*="/storage/"]').forEach(function(element) {
                var style = element.getAttribute('style') || '';
                var fallbackStyle = style.replace(/url\((['"]?)([^'")]*\/storage\/([^'")]+))\1\)/g, function(match, quote, fullUrl, storagePath) {
                    return 'url(' + quote + uploadedStorageBase.replace(/\/$/, '') + '/' + storagePath.replace(/^\/+/, '') + quote + ')';
                });

                if (fallbackStyle !== style) {
                    element.setAttribute('style', fallbackStyle);
                }
            });
        }

        function cleanUpiId(value) {
            return (value || '').replace(/\s+/g, '').trim();
        }

        function buildUpiLink(upiId) {
            var cleanedUpiId = cleanUpiId(upiId);

            if (!cleanedUpiId) {
                return '';
            }

            if (cleanedUpiId.indexOf('upi://') === 0) {
                return cleanedUpiId;
            }

            return 'upi://pay?pa=' + encodeURIComponent(cleanedUpiId) +
                '&pn=' + encodeURIComponent(payeeName || '') +
                '&cu=INR';
        }

        function makeUpiElementClickable(element, upiId) {
            var upiLink = buildUpiLink(upiId);

            if (!element || !upiLink) {
                return;
            }

            element.setAttribute('data-upi-link', upiLink);
            element.setAttribute('title', 'Open payment app');
            element.addEventListener('click', function(event) {
                event.preventDefault();
                window.location.href = upiLink;
            });
        }

        function applyUpiFixes() {
            markTemplateSections();
            normalizeSocialLinks();
            addStorageImageFallbacks();

            document.querySelectorAll('a[href^="upi://pay"]').forEach(function(anchor) {
                var href = anchor.getAttribute('href') || '';
                var match = href.match(/[?&]pa=([^&]+)/);

                if (match && match[1]) {
                    anchor.setAttribute('href', buildUpiLink(decodeURIComponent(match[1])));
                }
            });

            document.querySelectorAll('.upi_id').forEach(function(upiIdElement) {
                var upiId = upiIdElement.textContent || '';
                var container = upiIdElement.closest('.flex, .grid, div');
                var canvas = container ? container.querySelector('.upi_qr') : null;

                makeUpiElementClickable(canvas, upiId);

                if (container && !container.closest('a[href^="upi://pay"]')) {
                    makeUpiElementClickable(container, upiId);
                }
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', applyUpiFixes);
        } else {
            applyUpiFixes();
        }
    })();
</script>
