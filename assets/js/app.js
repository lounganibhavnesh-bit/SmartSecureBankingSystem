'use strict';

const BankingApp = (() => {
    const API = 'api.php?action=';
    const state = {
        admin: null,
        view: 'admin-dashboard',
        customers: [],
        accounts: [],
        pendingLoans: [],
        cards: [],
        recentTransactions: [],
        transferDraft: null,
        customerMode: 'create'
    };

    const $ = (selector, scope = document) => scope.querySelector(selector);
    const $$ = (selector, scope = document) => [...scope.querySelectorAll(selector)];

    const money = (value) => new Intl.NumberFormat('en-PK', {
        style: 'currency',
        currency: 'PKR',
        maximumFractionDigits: 2
    }).format(Number(value || 0));

    const escapeHtml = (value) => String(value ?? '')
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');

    const toast = (message, type = 'info') => {
        const el = $('#toast');
        const tone = {
            success: 'bg-emerald-600',
            error: 'bg-red-600',
            info: 'bg-slate-950',
            warning: 'bg-amber-600'
        }[type] || 'bg-slate-950';
        el.className = `fixed right-4 top-4 z-[80] max-w-sm rounded-2xl border border-white/10 px-5 py-4 text-sm font-semibold text-white shadow-premium ${tone}`;
        el.textContent = message;
        el.classList.remove('hidden');
        window.clearTimeout(toast.timer);
        toast.timer = window.setTimeout(() => el.classList.add('hidden'), 3200);
    };

    const api = async (action, options = {}) => {
        const response = await fetch(API + action, {
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                ...(options.headers || {})
            },
            ...options
        });
        const payload = await response.json().catch(() => ({ success: false, message: 'Invalid JSON response from backend.' }));
        if (!response.ok || payload.success === false) {
            throw new Error(payload.message || 'Request failed.');
        }
        return payload;
    };

    const formData = (form) => Object.fromEntries(new FormData(form).entries());

    const validateEmail = (email) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    const validateAccount = (account) => /^ACC\d{6,17}$/.test(String(account || '').trim());
    const validatePositiveAmount = (amount) => Number(amount) > 0;

    const setFieldError = (field, isError) => {
        if (!field) return;
        field.classList.toggle('field-error', Boolean(isError));
    };

    const validateCustomerPayload = (payload, mode = 'create') => {
        if (!payload.email || !validateEmail(payload.email)) {
            toast('Please enter a valid email address.', 'error');
            setFieldError($('#customer-email'), true);
            return false;
        }
        setFieldError($('#customer-email'), false);

        if (!payload.phone_number || !payload.address) {
            toast('Phone number and address are required.', 'error');
            return false;
        }

        if (mode === 'create' && (!payload.first_name || !payload.last_name || !payload.national_id || !payload.date_of_birth)) {
            toast('All customer registration fields are required.', 'error');
            return false;
        }
        return true;
    };

    const validateMoneyForm = (payload) => {
        if (!validateAccount(payload.account_number)) {
            toast('Account number must start with ACC and then digits.', 'error');
            return false;
        }
        if (!validatePositiveAmount(payload.amount)) {
            toast('Amount must be greater than 0.00.', 'error');
            return false;
        }
        return true;
    };

    const setAppVisibility = (loggedIn) => {
        $('#login-screen').classList.toggle('hidden', loggedIn);
        $('#app-shell').classList.toggle('hidden', !loggedIn);
    };

    const setView = (viewName) => {
        state.view = viewName;
        $$('.view-section').forEach(section => section.classList.add('hidden'));
        $(`#view-${viewName}`)?.classList.remove('hidden');
        $$('.nav-link').forEach(link => link.classList.toggle('active', link.dataset.view === viewName));
        const titles = {
            'admin-dashboard': 'Admin Dashboard',
            'customer-agent': 'Customer & Agent Dashboard',
            'ledger': 'Statement & Ledger',
            'data-map': 'Schema Mapping'
        };
        $('#page-title').textContent = titles[viewName] || 'Smart Banking';
        closeSidebar();
    };

    const openSidebar = () => {
        $('#sidebar').classList.remove('-translate-x-full');
        $('#sidebar-overlay').classList.remove('hidden');
    };

    const closeSidebar = () => {
        if (window.innerWidth < 1024) {
            $('#sidebar').classList.add('-translate-x-full');
            $('#sidebar-overlay').classList.add('hidden');
        }
    };

    const hydrateAdmin = (admin) => {
        state.admin = admin;
        $('#admin-name').textContent = admin?.full_name || 'Admin';
        $('#admin-username').textContent = admin?.username || '';
    };

    const statusBadge = (status) => {
        const safe = escapeHtml(status);
        const classes = {
            Active: 'bg-emerald-100 text-emerald-700 ring-emerald-600/10',
            Approved: 'bg-emerald-100 text-emerald-700 ring-emerald-600/10',
            Paid: 'bg-emerald-100 text-emerald-700 ring-emerald-600/10',
            Pending: 'bg-amber-100 text-amber-700 ring-amber-600/10',
            Suspended: 'bg-red-100 text-red-700 ring-red-600/10',
            Blocked: 'bg-red-100 text-red-700 ring-red-600/10',
            Rejected: 'bg-red-100 text-red-700 ring-red-600/10',
            Closed: 'bg-slate-200 text-slate-700 ring-slate-600/10',
            Expired: 'bg-slate-200 text-slate-700 ring-slate-600/10'
        }[status] || 'bg-slate-100 text-slate-700 ring-slate-600/10';
        return `<span class="inline-flex rounded-full px-3 py-1 text-xs font-black ring-1 ring-inset ${classes}">${safe}</span>`;
    };

    const typeBadge = (type) => {
        const classes = {
            Deposit: 'bg-emerald-100 text-emerald-700',
            Withdrawal: 'bg-red-100 text-red-700',
            Transfer_Sent: 'bg-indigo-100 text-indigo-700',
            Transfer_Received: 'bg-sky-100 text-sky-700'
        }[type] || 'bg-slate-100 text-slate-700';
        return `<span class="rounded-full px-3 py-1 text-xs font-black ${classes}">${escapeHtml(type)}</span>`;
    };

    const renderStats = (stats) => {
        const cards = [
            {
                label: 'Total System Deposits',
                value: money(stats.totalDeposits),
                note: 'SUM Deposit transactions',
                accent: 'from-emerald-500 to-teal-600'
            },
            {
                label: 'Active Loans',
                value: stats.activeLoans,
                note: 'Approved loan count',
                accent: 'from-indigo-500 to-violet-600'
            },
            {
                label: 'Accounts Pending Approval',
                value: stats.accountsPendingApproval,
                note: 'No Pending status in schema',
                accent: 'from-amber-500 to-orange-600'
            },
            {
                label: 'Blocked Cards',
                value: stats.blockedCards,
                note: 'ATM_Cards.status = Blocked',
                accent: 'from-red-500 to-rose-600'
            }
        ];

        $('#stats-grid').innerHTML = cards.map(card => `
            <article class="card-hover overflow-hidden rounded-[1.75rem] border border-slate-200 bg-white shadow-soft">
                <div class="h-2 bg-gradient-to-r ${card.accent}"></div>
                <div class="p-5">
                    <p class="text-sm font-bold text-slate-500">${escapeHtml(card.label)}</p>
                    <p class="mt-3 text-3xl font-black tracking-tight text-slate-950">${escapeHtml(card.value)}</p>
                    <p class="mt-2 text-xs font-semibold text-slate-400">${escapeHtml(card.note)}</p>
                </div>
            </article>
        `).join('');
    };

    const renderCustomers = () => {
        const query = ($('#customer-search')?.value || '').toLowerCase();
        const rows = state.customers.filter(c => JSON.stringify(c).toLowerCase().includes(query));
        $('#customers-body').innerHTML = rows.length ? rows.map(customer => `
            <tr class="hover:bg-slate-50">
                <td class="px-4 py-3">
                    <div class="font-black text-slate-950">${escapeHtml(customer.first_name)} ${escapeHtml(customer.last_name)}</div>
                    <div class="text-xs text-slate-500">ID: ${escapeHtml(customer.customer_id)}</div>
                </td>
                <td class="px-4 py-3 font-semibold text-slate-700">${escapeHtml(customer.email)}</td>
                <td class="px-4 py-3 font-semibold text-slate-700">${escapeHtml(customer.phone_number)}</td>
                <td class="px-4 py-3 text-slate-600">${escapeHtml(customer.national_id)}</td>
                <td class="max-w-xs px-4 py-3 text-slate-600">${escapeHtml(customer.address)}</td>
                <td class="px-4 py-3 text-slate-600">${escapeHtml(customer.date_of_birth)}</td>
                <td class="px-4 py-3 text-right">
                    <button class="edit-customer rounded-xl bg-slate-950 px-3 py-2 text-xs font-black text-white transition hover:bg-indigo-900" data-id="${customer.customer_id}" type="button">Edit</button>
                </td>
            </tr>
        `).join('') : emptyRow(7, 'No customers found.');
    };

    const renderLoans = () => {
        $('#loans-panel').innerHTML = state.pendingLoans.length ? state.pendingLoans.map(loan => `
            <div class="rounded-3xl border border-slate-200 bg-slate-50 p-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="font-black text-slate-950">${escapeHtml(loan.applicant)}</p>
                        <p class="mt-1 text-sm text-slate-500">${escapeHtml(loan.loan_type)} • ${money(loan.loan_amount)}</p>
                    </div>
                    ${statusBadge(loan.status)}
                </div>
                <div class="mt-4 grid grid-cols-2 gap-3">
                    <button class="loan-action rounded-2xl bg-emerald-600 px-4 py-3 text-sm font-black text-white transition hover:bg-emerald-700" data-id="${loan.loan_id}" data-status="Approved" type="button">Approve</button>
                    <button class="loan-action rounded-2xl bg-red-600 px-4 py-3 text-sm font-black text-white transition hover:bg-red-700" data-id="${loan.loan_id}" data-status="Rejected" type="button">Reject</button>
                </div>
            </div>
        `).join('') : '<div class="rounded-3xl border border-emerald-100 bg-emerald-50 p-5 text-sm font-bold text-emerald-800">No pending loans right now.</div>';
    };

    const renderCards = () => {
        $('#cards-body').innerHTML = state.cards.length ? state.cards.map(card => `
            <tr class="hover:bg-slate-50">
                <td class="px-4 py-3 font-black text-slate-950">${escapeHtml(card.cardholder_name)}</td>
                <td class="px-4 py-3 font-semibold text-slate-700">${escapeHtml(card.account_number)}</td>
                <td class="px-4 py-3 font-black tracking-widest text-slate-700">${escapeHtml(card.masked_card_number)}</td>
                <td class="px-4 py-3 text-slate-600">${escapeHtml(card.expiry_date)}</td>
                <td class="px-4 py-3">${statusBadge(card.card_status)}</td>
                <td class="px-4 py-3 text-right">
                    <select class="card-status-select rounded-xl border border-slate-200 px-3 py-2 text-xs font-bold outline-none focus:ring-4 focus:ring-indigo-100" data-id="${card.card_id}">
                        ${['Active', 'Blocked', 'Expired'].map(s => `<option value="${s}" ${s === card.card_status ? 'selected' : ''}>${s}</option>`).join('')}
                    </select>
                </td>
            </tr>
        `).join('') : emptyRow(6, 'No ATM cards found.');
    };

    const renderAccountCards = () => {
        $('#account-cards').innerHTML = state.accounts.length ? state.accounts.map(account => `
            <article class="card-hover rounded-[1.75rem] border border-slate-200 bg-gradient-to-br from-white to-slate-50 p-5 shadow-soft">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-black uppercase tracking-[0.2em] text-indigo-600">${escapeHtml(account.account_type)}</p>
                        <h3 class="mt-2 font-black text-slate-950">${escapeHtml(account.account_number)}</h3>
                        <p class="mt-1 text-sm text-slate-500">${escapeHtml(account.customer_name)}</p>
                    </div>
                    ${statusBadge(account.account_status)}
                </div>
                <p class="mt-6 text-3xl font-black tracking-tight text-slate-950">${money(account.balance)}</p>
                <button class="load-account-statement mt-5 w-full rounded-2xl bg-slate-950 px-4 py-3 text-sm font-black text-white transition hover:bg-indigo-900" data-account="${escapeHtml(account.account_number)}" type="button">View Statement</button>
            </article>
        `).join('') : '<div class="col-span-full rounded-3xl border border-amber-200 bg-amber-50 p-5 text-sm font-bold text-amber-900">No accounts found. Create one first.</div>';
    };

    const optionMarkup = (accounts = state.accounts) => accounts.map(account => `
        <option value="${escapeHtml(account.account_number)}">${escapeHtml(account.account_number)} • ${escapeHtml(account.customer_name)} • ${money(account.balance)}</option>
    `).join('');

    const renderSelects = () => {
        const options = optionMarkup();
        $('#source-account').innerHTML = '<option value="">Select source account</option>' + options;
        $('#statement-account').innerHTML = '<option value="">Select account</option>' + options;
        $$('.account-select').forEach(select => {
            select.innerHTML = '<option value="">Select account</option>' + options;
        });

        $('#account-customer').innerHTML = '<option value="">Select customer</option>' + state.customers.map(customer => `
            <option value="${customer.customer_id}">${escapeHtml(customer.first_name)} ${escapeHtml(customer.last_name)} • ${escapeHtml(customer.email)}</option>
        `).join('');
    };

    const renderRecentTransactions = () => {
        $('#recent-transactions-body').innerHTML = state.recentTransactions.length ? state.recentTransactions.map(txn => `
            <tr class="hover:bg-slate-50">
                <td class="px-4 py-3 font-black text-slate-950">#${escapeHtml(txn.transaction_id)}</td>
                <td class="px-4 py-3 font-semibold text-slate-700">${escapeHtml(txn.account_number)}</td>
                <td class="px-4 py-3">${typeBadge(txn.transaction_type)}</td>
                <td class="px-4 py-3 font-black text-slate-950">${money(txn.amount)}</td>
                <td class="px-4 py-3 text-slate-600">${escapeHtml(txn.counterpart_account)}</td>
                <td class="px-4 py-3 text-slate-600">${escapeHtml(txn.date_time)}</td>
            </tr>
        `).join('') : emptyRow(6, 'No transactions found.');
    };

    const renderStatement = (rows) => {
        $('#statement-body').innerHTML = rows.length ? rows.map(txn => `
            <tr class="hover:bg-slate-50">
                <td class="px-4 py-3 font-black text-slate-950">#${escapeHtml(txn.transaction_id)}</td>
                <td class="px-4 py-3">${typeBadge(txn.transaction_type)}</td>
                <td class="px-4 py-3 font-black text-slate-950">${money(txn.amount)}</td>
                <td class="px-4 py-3 text-slate-600">${escapeHtml(txn.counterpart_account)}</td>
                <td class="px-4 py-3 text-slate-600">${escapeHtml(txn.date_time)}</td>
            </tr>
        `).join('') : emptyRow(5, 'No statement entries found for this account.');
    };

    const emptyRow = (cols, message) => `<tr><td colspan="${cols}" class="px-4 py-8 text-center text-sm font-bold text-slate-400">${escapeHtml(message)}</td></tr>`;

    const renderAll = (data) => {
        if (data.stats) renderStats(data.stats);
        state.customers = data.customers || state.customers;
        state.accounts = data.accounts || state.accounts;
        state.pendingLoans = data.pendingLoans || state.pendingLoans;
        state.cards = data.cards || state.cards;
        state.recentTransactions = data.recentTransactions || state.recentTransactions;

        renderCustomers();
        renderLoans();
        renderCards();
        renderAccountCards();
        renderSelects();
        renderRecentTransactions();
    };

    const loadDashboard = async () => {
        try {
            const data = await api('dashboard');
            renderAll(data);
            if (state.accounts[0] && !$('#statement-account').value) {
                $('#statement-account').value = state.accounts[0].account_number;
                await loadStatement(state.accounts[0].account_number);
            }
        } catch (error) {
            toast(error.message, 'error');
            if (error.message.toLowerCase().includes('unauthorized')) {
                setAppVisibility(false);
            }
        }
    };

    const loadStatement = async (accountNumber) => {
        if (!validateAccount(accountNumber)) {
            toast('Choose a valid account number starting with ACC.', 'error');
            return;
        }
        try {
            const data = await api(`statement&account_number=${encodeURIComponent(accountNumber)}`);
            renderStatement(data.statement || []);
            $('#statement-account').value = accountNumber;
        } catch (error) {
            toast(error.message, 'error');
        }
    };

    const openCustomerModal = (mode, customer = null) => {
        state.customerMode = mode;
        $('#customer-modal-title').textContent = mode === 'create' ? 'New Customer' : 'Edit Customer Contact';
        $('#customer-form').reset();
        $('#customer-id').value = customer?.customer_id || '';
        $('#customer-first-name').value = customer?.first_name || '';
        $('#customer-last-name').value = customer?.last_name || '';
        $('#customer-email').value = customer?.email || '';
        $('#customer-phone').value = customer?.phone_number || '';
        $('#customer-national-id').value = customer?.national_id || '';
        $('#customer-dob').value = customer?.date_of_birth || '';
        $('#customer-address').value = customer?.address || '';

        ['customer-first-name', 'customer-last-name', 'customer-national-id', 'customer-dob'].forEach(id => {
            const field = $('#' + id);
            field.disabled = mode === 'edit';
            field.closest('div')?.classList.toggle('opacity-60', mode === 'edit');
        });

        $('#customer-modal').classList.remove('hidden');
        $('#customer-modal').classList.add('flex');
        document.body.classList.add('modal-open');
    };

    const openAccountModal = () => {
        $('#account-form').reset();
        const random = Math.floor(10000000 + Math.random() * 89999999);
        $('#new-account-number').value = `ACC${random}`;
        $('#account-modal').classList.remove('hidden');
        $('#account-modal').classList.add('flex');
        document.body.classList.add('modal-open');
    };

    const closeModals = () => {
        ['customer-modal', 'account-modal'].forEach(id => {
            $('#' + id).classList.add('hidden');
            $('#' + id).classList.remove('flex');
        });
        document.body.classList.remove('modal-open');
    };

    const submitCustomer = async (event) => {
        event.preventDefault();
        const payload = formData(event.currentTarget);
        if (!validateCustomerPayload(payload, state.customerMode)) return;
        try {
            const action = state.customerMode === 'create' ? 'create_customer' : 'update_customer';
            const data = await api(action, { method: 'POST', body: JSON.stringify(payload) });
            state.customers = data.customers || state.customers;
            closeModals();
            await loadDashboard();
            toast(data.message, 'success');
        } catch (error) {
            toast(error.message, 'error');
        }
    };

    const submitAccount = async (event) => {
        event.preventDefault();
        const payload = formData(event.currentTarget);
        if (!validateAccount(payload.account_number)) {
            toast('Account number must start with ACC and then digits only.', 'error');
            setFieldError($('#new-account-number'), true);
            return;
        }
        setFieldError($('#new-account-number'), false);
        if (Number(payload.balance || 0) < 0) {
            toast('Opening balance cannot be negative.', 'error');
            return;
        }
        try {
            const data = await api('create_account', { method: 'POST', body: JSON.stringify(payload) });
            closeModals();
            await loadDashboard();
            toast(data.message, 'success');
        } catch (error) {
            toast(error.message, 'error');
        }
    };

    const prepareTransfer = (event) => {
        event.preventDefault();
        const payload = formData(event.currentTarget);
        if (!validateAccount(payload.source_account)) {
            toast('Select a valid source account.', 'error');
            return;
        }
        if (!validateAccount(payload.recipient_account)) {
            toast('Recipient account must start with ACC and then digits.', 'error');
            setFieldError($('#recipient-account'), true);
            return;
        }
        setFieldError($('#recipient-account'), false);
        if (payload.source_account === payload.recipient_account) {
            toast('Source and recipient account cannot be same.', 'error');
            return;
        }
        if (!validatePositiveAmount(payload.amount)) {
            toast('Transfer amount must be greater than 0.00.', 'error');
            setFieldError($('#transfer-amount'), true);
            return;
        }
        setFieldError($('#transfer-amount'), false);
        state.transferDraft = payload;
        $('#transfer-confirmation').classList.remove('hidden');
        $('#transfer-step-1').className = 'rounded-2xl bg-emerald-600 px-4 py-3 text-center text-white';
        $('#transfer-step-2').className = 'rounded-2xl bg-indigo-600 px-4 py-3 text-center text-white';
        toast('Transfer validated. Please confirm secure sequence.', 'info');
    };

    const confirmTransfer = async () => {
        if (!state.transferDraft) {
            toast('Prepare a transfer first.', 'warning');
            return;
        }
        try {
            const data = await api('transfer', { method: 'POST', body: JSON.stringify(state.transferDraft) });
            $('#transfer-form').reset();
            $('#transfer-confirmation').classList.add('hidden');
            $('#transfer-step-1').className = 'rounded-2xl bg-indigo-600 px-4 py-3 text-center text-white';
            $('#transfer-step-2').className = 'rounded-2xl bg-slate-100 px-4 py-3 text-center text-slate-500';
            state.transferDraft = null;
            await loadDashboard();
            toast(data.message, 'success');
        } catch (error) {
            toast(error.message, 'error');
        }
    };

    const submitDeposit = async (event) => {
        event.preventDefault();
        const payload = formData(event.currentTarget);
        if (!validateMoneyForm(payload)) return;
        try {
            const data = await api('deposit', { method: 'POST', body: JSON.stringify(payload) });
            event.currentTarget.reset();
            await loadDashboard();
            toast(data.message, 'success');
        } catch (error) {
            toast(error.message, 'error');
        }
    };

    const submitWithdraw = async (event) => {
        event.preventDefault();
        const payload = formData(event.currentTarget);
        if (!validateMoneyForm(payload)) return;
        try {
            const data = await api('withdraw', { method: 'POST', body: JSON.stringify(payload) });
            event.currentTarget.reset();
            await loadDashboard();
            toast(data.message, 'success');
        } catch (error) {
            toast(error.message, 'error');
        }
    };

    const updateLoan = async (button) => {
        try {
            const payload = { loan_id: button.dataset.id, status: button.dataset.status };
            const data = await api('update_loan', { method: 'POST', body: JSON.stringify(payload) });
            await loadDashboard();
            toast(data.message, 'success');
        } catch (error) {
            toast(error.message, 'error');
        }
    };

    const updateCard = async (select) => {
        try {
            const data = await api('update_card', {
                method: 'POST',
                body: JSON.stringify({ card_id: select.dataset.id, status: select.value })
            });
            state.cards = data.cards || state.cards;
            renderCards();
            toast(data.message, 'success');
        } catch (error) {
            toast(error.message, 'error');
        }
    };

    const bindEvents = () => {
        $('#login-form').addEventListener('submit', async (event) => {
            event.preventDefault();
            try {
                const data = await api('login', { method: 'POST', body: JSON.stringify(formData(event.currentTarget)) });
                hydrateAdmin(data.admin);
                setAppVisibility(true);
                await loadDashboard();
                setView('admin-dashboard');
                toast('Login successful.', 'success');
            } catch (error) {
                toast(error.message, 'error');
            }
        });

        $$('.password-toggle').forEach(button => {
            button.addEventListener('click', () => {
                const target = $('#' + button.dataset.target);
                const isPassword = target.type === 'password';
                target.type = isPassword ? 'text' : 'password';
                button.textContent = isPassword ? 'HIDE' : 'SHOW';
            });
        });

        $$('.nav-link').forEach(button => button.addEventListener('click', () => setView(button.dataset.view)));
        $('#open-sidebar').addEventListener('click', openSidebar);
        $('#close-sidebar').addEventListener('click', closeSidebar);
        $('#sidebar-overlay').addEventListener('click', closeSidebar);
        $('#refresh-btn').addEventListener('click', loadDashboard);
        $('#logout-btn').addEventListener('click', async () => {
            try { await api('logout', { method: 'POST', body: '{}' }); } catch (_) {}
            setAppVisibility(false);
            toast('Logged out successfully.', 'info');
        });

        $('#customer-search').addEventListener('input', renderCustomers);
        $('#new-customer-btn').addEventListener('click', () => openCustomerModal('create'));
        $('#new-account-btn').addEventListener('click', openAccountModal);
        $$('.modal-close').forEach(button => button.addEventListener('click', closeModals));
        $('#customer-modal').addEventListener('click', (event) => { if (event.target.id === 'customer-modal') closeModals(); });
        $('#account-modal').addEventListener('click', (event) => { if (event.target.id === 'account-modal') closeModals(); });

        $('#customer-form').addEventListener('submit', submitCustomer);
        $('#account-form').addEventListener('submit', submitAccount);
        $('#transfer-form').addEventListener('submit', prepareTransfer);
        $('#confirm-transfer-btn').addEventListener('click', confirmTransfer);
        $('#deposit-form').addEventListener('submit', submitDeposit);
        $('#withdraw-form').addEventListener('submit', submitWithdraw);
        $('#statement-form').addEventListener('submit', (event) => {
            event.preventDefault();
            loadStatement($('#statement-account').value);
        });

        document.addEventListener('click', (event) => {
            const edit = event.target.closest('.edit-customer');
            if (edit) {
                const customer = state.customers.find(c => String(c.customer_id) === String(edit.dataset.id));
                if (customer) openCustomerModal('edit', customer);
            }

            const loanAction = event.target.closest('.loan-action');
            if (loanAction) updateLoan(loanAction);

            const statementButton = event.target.closest('.load-account-statement');
            if (statementButton) {
                setView('ledger');
                loadStatement(statementButton.dataset.account);
            }
        });

        document.addEventListener('change', (event) => {
            const cardSelect = event.target.closest('.card-status-select');
            if (cardSelect) updateCard(cardSelect);
        });
    };

    const checkSession = async () => {
        try {
            const data = await api('me');
            if (data.loggedIn) {
                hydrateAdmin(data.admin);
                setAppVisibility(true);
                await loadDashboard();
                setView('admin-dashboard');
            } else {
                setAppVisibility(false);
            }
        } catch (_) {
            setAppVisibility(false);
        }
    };

    const init = () => {
        bindEvents();
        checkSession();
    };

    return { init, loadDashboard };
})();

document.addEventListener('DOMContentLoaded', BankingApp.init);
