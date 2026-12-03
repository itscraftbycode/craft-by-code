import Alpine from '@alpinejs/csp';

document.addEventListener('alpine:init', () => {
    Alpine.data('toggleFlag', () => ({
        active: false,
        init() {
            this.active = this.$el.dataset.initial === 'true';
        },
        get isInactive() {
            return !this.active;
        },
        toggle() {
            this.active = !this.active;
        },
        show() {
            this.active = true;
        },
        hide() {
            this.active = false;
        },
    }));

    Alpine.data('loginPassword', () => ({
        showPass: false,
        get isHidden() {
            return !this.showPass;
        },
        get inputType() {
            return this.showPass ? 'text' : 'password';
        },
        toggle() {
            this.showPass = !this.showPass;
        },
    }));

    Alpine.data('adminSidebar', () => ({
        sidebarOpen: false,
        get sidebarTransformClass() {
            return this.sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0';
        },
        toggle() {
            this.sidebarOpen = !this.sidebarOpen;
        },
        close() {
            this.sidebarOpen = false;
        },
    }));

    Alpine.data('navbarMenu', () => ({
        mobileMenuOpen: false,
        scrolled: false,
        init() {
            window.addEventListener('scroll', () => {
                this.scrolled = window.scrollY > 20;
            }, { passive: true });
        },
        get isClosed() {
            return !this.mobileMenuOpen;
        },
        get pillClass() {
            return this.scrolled
                ? 'bg-white/95 dark:bg-slate-900/95 backdrop-blur-xl shadow-[0_12px_36px_rgba(15,23,42,0.08)] dark:shadow-[0_12px_36px_rgba(0,0,0,0.45)] border-slate-200/80 dark:border-slate-700/80'
                : 'bg-white/90 dark:bg-slate-900/85 backdrop-blur-md shadow-[0_8px_30px_rgba(15,23,42,0.05)] dark:shadow-[0_8px_30px_rgba(0,0,0,0.35)] border-slate-200/60 dark:border-slate-800';
        },
        toggleMobile() {
            this.mobileMenuOpen = !this.mobileMenuOpen;
        },
    }));

    Alpine.data('dropdownState', () => ({
        open: false,
        init() {
            this.open = this.$el.dataset.initial === 'true';
        },
        get iconClass() {
            return this.open ? 'rotate-180' : '';
        },
        show() {
            this.open = true;
        },
        hide() {
            this.open = false;
        },
        toggle() {
            this.open = !this.open;
        },
    }));

    Alpine.data('imageUploadPreview', () => ({
        filePreview: '',
        directImageUrl: '',
        init() {
            this.directImageUrl = this.$el.dataset.initialUrl || '';
        },
        get hasPreview() {
            return Boolean(this.filePreview || this.directImageUrl);
        },
        get noPreview() {
            return !this.hasPreview;
        },
        get previewSrc() {
            return this.filePreview || this.directImageUrl;
        },
        updateFilePreview(e) {
            const file = e.target.files[0];
            if (file) {
                if (file.size > 8 * 1024 * 1024) {
                    alert('File is too large! Maximum allowed image size is 8MB.');
                    e.target.value = '';
                    return;
                }
                this.filePreview = URL.createObjectURL(file);
            } else {
                this.filePreview = '';
            }
        },
    }));

    Alpine.data('craftChatbot', () => {
        const storageKey = 'cbc_chat_history';

        const formatMessage = (msg) => {
            const isUser = msg?.role === 'user';
            const links = Array.isArray(msg?.links) ? msg.links : [];
            return {
                role: isUser ? 'user' : 'bot',
                text: String(msg?.text ?? ''),
                links,
                hasLinks: links.length > 0,
                wrapperClass: isUser ? 'flex justify-end' : 'flex justify-start',
                bubbleClass: isUser
                    ? 'max-w-[85%] rounded-2xl rounded-br-sm bg-blue-600 text-white px-3.5 py-2.5 text-xs sm:text-[13px] leading-relaxed shadow-sm'
                    : 'max-w-[88%] rounded-2xl rounded-bl-sm bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 text-slate-700 dark:text-slate-200 px-3.5 py-2.5 text-xs sm:text-[13px] leading-relaxed shadow-sm',
            };
        };

        return {
            open: false,
            loading: false,
            input: '',
            messageUrl: '',
            leadUrl: '',
            brandName: 'CraftByCode',
            messages: [],
            suggestions: ['Explore Services', 'MVP & Pricing', 'SaaS & DevOps', 'Book Discovery Call'],
            showLeadForm: false,
            leadSubmitting: false,
            leadError: '',
            lead: { name: '', email: '', message: '' },

            get isClosed() {
                return !this.open;
            },
            get assistantTitle() {
                return `${this.brandName} Assistant`;
            },
            get triggerLabel() {
                return this.open ? 'Close Chat' : 'Chat with Us';
            },
            get hasSuggestions() {
                return this.suggestions.length > 0;
            },
            get hasLeadError() {
                return Boolean(this.leadError);
            },
            get leadButtonLabel() {
                return this.leadSubmitting ? 'Sending...' : 'Send Request';
            },
            get isSendDisabled() {
                return this.loading || !this.input.trim();
            },

            init() {
                this.messageUrl = this.$el.dataset.messageUrl || '/chatbot/message';
                this.leadUrl = this.$el.dataset.leadUrl || '/chatbot/lead';
                this.brandName = this.$el.dataset.brandName || 'CraftByCode';
                this.messages = [this.welcomeMessage()];

                try {
                    const saved = sessionStorage.getItem(storageKey);
                    if (saved) {
                        const parsed = JSON.parse(saved);
                        if (Array.isArray(parsed) && parsed.length > 0) {
                            this.messages = parsed.slice(-20).map(formatMessage);
                        }
                    }
                } catch (e) {}
            },

            welcomeMessage() {
                return formatMessage({
                    role: 'bot',
                    text: `Hi there! I'm the ${this.brandName} assistant. Ask me about startup MVPs, SaaS platforms, DevOps & Cloud, AI automation, timelines, or book a discovery call.`,
                    links: [],
                });
            },

            toggle() {
                this.open = !this.open;
                if (this.open) {
                    this.$nextTick(() => this.scrollBottom());
                }
            },

            close() {
                this.open = false;
            },

            hideLeadForm() {
                this.showLeadForm = false;
            },

            persist() {
                try {
                    const raw = this.messages.slice(-20).map((m) => ({ role: m.role, text: m.text, links: m.links }));
                    sessionStorage.setItem(storageKey, JSON.stringify(raw));
                } catch (e) {}
            },

            scrollBottom() {
                if (this.$refs.chatBody) {
                    this.$refs.chatBody.scrollTop = this.$refs.chatBody.scrollHeight;
                }
            },

            resetChat() {
                this.messages = [this.welcomeMessage()];
                this.suggestions = ['Explore Services', 'MVP & Pricing', 'SaaS & DevOps', 'Book Discovery Call'];
                this.showLeadForm = false;
                this.leadError = '';
                this.persist();
            },

            sendQuickSuggestion(e) {
                const chip = e?.currentTarget?.dataset?.suggestion;
                if (chip) {
                    this.input = chip;
                    this.send();
                }
            },

            async send() {
                const text = (this.input || '').trim();
                if (!text || this.loading) return;

                this.messages.push(formatMessage({ role: 'user', text, links: [] }));
                this.input = '';
                this.loading = true;
                this.persist();
                this.$nextTick(() => this.scrollBottom());

                try {
                    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                    const res = await fetch(this.messageUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                        },
                        body: JSON.stringify({ message: text }),
                    });

                    if (res.status === 429) {
                        this.messages.push(formatMessage({ role: 'bot', text: 'You are sending messages too fast. Please wait a few seconds and try again.', links: [] }));
                    } else if (!res.ok) {
                        this.messages.push(formatMessage({ role: 'bot', text: 'Sorry, I could not process that right now. Please try again or visit our Contact page.', links: [] }));
                    } else {
                        const data = await res.json();
                        this.messages.push(formatMessage({
                            role: 'bot',
                            text: data.reply || 'Thanks for reaching out!',
                            links: Array.isArray(data.links) ? data.links : [],
                        }));
                        if (Array.isArray(data.suggestions)) {
                            this.suggestions = data.suggestions;
                        }
                        if (data.show_lead_form) {
                            this.showLeadForm = true;
                        }
                    }
                } catch (e) {
                    this.messages.push(formatMessage({ role: 'bot', text: 'Connection issue detected. Please check your internet connection or use our Contact page.', links: [] }));
                } finally {
                    this.loading = false;
                    this.persist();
                    this.$nextTick(() => this.scrollBottom());
                }
            },

            async submitLead() {
                if (this.leadSubmitting) return;
                this.leadSubmitting = true;
                this.leadError = '';

                try {
                    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                    const res = await fetch(this.leadUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                        },
                        body: JSON.stringify(this.lead),
                    });

                    const data = await res.json().catch(() => ({}));
                    if (!res.ok) {
                        const firstErr = data?.errors ? Object.values(data.errors)[0]?.[0] : null;
                        this.leadError = firstErr || data.message || 'Please enter a valid name, email, and project message.';
                        return;
                    }

                    this.showLeadForm = false;
                    this.lead = { name: '', email: '', message: '' };
                    this.messages.push(formatMessage({ role: 'bot', text: data.reply || 'Your request has been submitted!', links: [] }));
                    this.persist();
                    this.$nextTick(() => this.scrollBottom());
                } catch (e) {
                    this.leadError = 'Unable to send request right now. Please try the Contact page.';
                } finally {
                    this.leadSubmitting = false;
                }
            },
        };
    });
});

window.Alpine = Alpine;
Alpine.start();
