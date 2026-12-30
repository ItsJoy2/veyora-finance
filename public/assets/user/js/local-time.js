    (function () {
        'use strict';

        const formatLocalTime = () => {
            document.querySelectorAll('[data-local-time]').forEach(element => {
                if (element.dataset.localTimeInitialized === 'true') {
                    return;
                }

                const value = element.dataset.localTime;

                if (!value) {
                    return;
                }

                const date = new Date(value);

                if (Number.isNaN(date.getTime())) {
                    element.textContent = '—';
                    return;
                }

                const format = element.dataset.timeFormat || 'datetime';

                const options = {
                    date: {
                        day: '2-digit',
                        month: 'short',
                        year: 'numeric'
                    },
                    time: {
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit',
                        hour12: true
                    },
                    datetime: {
                        day: '2-digit',
                        month: 'short',
                        year: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit',
                        hour12: true
                    }
                };

                element.textContent = new Intl.DateTimeFormat(
                    undefined,
                    options[format] || options.datetime
                ).format(date);

                element.dataset.localTimeInitialized = 'true';
                element.title = Intl.DateTimeFormat().resolvedOptions().timeZone;
            });
        };

        const init = () => {
            formatLocalTime();

            // Automatically format dynamically added table rows.
            const observer = new MutationObserver(formatLocalTime);

            observer.observe(document.body, {
                childList: true,
                subtree: true
            });
        };

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', init);
        } else {
            init();
        }
    })();