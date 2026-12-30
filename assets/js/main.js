(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        const toggle = document.querySelector('.menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');

        if (toggle && mobileMenu) {
            toggle.addEventListener('click', function () {
                const isOpen = toggle.getAttribute('aria-expanded') === 'true';

                toggle.setAttribute('aria-expanded', String(!isOpen));
                mobileMenu.classList.toggle('is-open', !isOpen);
                document.body.classList.toggle('menu-open', !isOpen);
            });

            mobileMenu.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', function () {
                    toggle.setAttribute('aria-expanded', 'false');
                    mobileMenu.classList.remove('is-open');
                    document.body.classList.remove('menu-open');
                });
            });
        }

        document.querySelectorAll('[data-ap100-form]').forEach(function (form) {
            form.addEventListener('submit', async function (event) {
                event.preventDefault();

                if (!form.checkValidity()) {
                    form.reportValidity();
                    return;
                }

                const button = form.querySelector('[type="submit"]');
                const message = form.querySelector('[data-ap100-message]');
                const originalText = button.textContent;

                button.disabled = true;
                button.textContent = 'Отправляем…';
                message.textContent = '';
                message.classList.remove('is-success', 'is-error');

                try {
                    const data = new FormData(form);
                    data.append('action', 'ap100_submit_form');

                    const response = await fetch(AP100.ajaxUrl, {
                        method: 'POST',
                        body: data,
                        credentials: 'same-origin'
                    });

                    const result = await response.json();

                    if (!response.ok || !result.success) {
                        throw new Error(
                            result.data && result.data.message
                                ? result.data.message
                                : 'Не удалось отправить заявку.'
                        );
                    }

                    message.textContent = result.data.message;
                    message.classList.add('is-success');
                    form.reset();
                } catch (error) {
                    message.textContent = error.message || 'Не удалось отправить заявку. Попробуйте ещё раз.';
                    message.classList.add('is-error');
                } finally {
                    button.disabled = false;
                    button.textContent = originalText;
                }
            });
        });

        function debounce(fn, delay) {
            let timer;

            return function () {
                const args = arguments;
                const context = this;

                clearTimeout(timer);

                timer = setTimeout(function () {
                    fn.apply(context, args);
                }, delay);
            };
        }

        document.querySelectorAll('[data-ap100-locations]').forEach(function (input) {
            const listId = input.getAttribute('list');
            const list = listId ? document.getElementById(listId) : null;
            const type = input.getAttribute('data-ap100-locations');

            if (!list || !type || !AP100.restUrl) {
                return;
            }

            let controller;

            const load = debounce(async function () {
                const query = input.value.trim();

                list.innerHTML = '';

                if (query.length < 2) {
                    return;
                }

                if (controller) {
                    controller.abort();
                }

                controller = new AbortController();

                try {
                    const url = AP100.restUrl.replace(/\/$/, '')
                        + '/locations?type=' + encodeURIComponent(type)
                        + '&q=' + encodeURIComponent(query);

                    const response = await fetch(url, {
                        signal: controller.signal
                    });

                    if (!response.ok) {
                        return;
                    }

                    const items = await response.json();

                    items.forEach(function (item) {
                        const option = document.createElement('option');
                        option.value = item.name;
                        option.label = item.name;
                        list.appendChild(option);
                    });
                } catch (error) {
                    if (error.name !== 'AbortError') {
                        // Фильтр продолжает работать без подсказок.
                    }
                }
            }, 250);

            input.addEventListener('input', load);
        });
    });
}());