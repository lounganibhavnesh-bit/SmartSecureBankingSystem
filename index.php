<?php
// Smart Secure Banking Management System
// Dynamic Tailwind frontend with Vanilla JS and PHP/MySQL API backend.
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Secure Banking Management System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'Roboto', 'ui-sans-serif', 'system-ui']
                    },
                    colors: {
                        navy: '#0F172A',
                        ink: '#111827',
                        indigoPremium: '#4F46E5',
                        emeraldFinance: '#10B981'
                    },
                    boxShadow: {
                        premium: '0 24px 80px rgba(15, 23, 42, 0.18)',
                        soft: '0 18px 45px rgba(15, 23, 42, 0.10)'
                    }
                }
            }
        };
    </script>
    <link rel="stylesheet" href="assets/css/theme.css">
</head>
<body class="min-h-screen bg-navy text-slate-900 antialiased">
    <div id="toast" class="fixed right-4 top-4 z-[80] hidden max-w-sm rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm font-semibold text-white shadow-premium"></div>

    <section id="login-screen" class="min-h-screen overflow-hidden bg-[radial-gradient(circle_at_top_left,rgba(16,185,129,0.24),transparent_28%),radial-gradient(circle_at_bottom_right,rgba(79,70,229,0.28),transparent_30%),linear-gradient(135deg,#0F172A,#111827)] px-5 py-8">
        <div class="mx-auto grid min-h-[calc(100vh-4rem)] max-w-6xl items-center gap-10 lg:grid-cols-[1.05fr_0.95fr]">
            <div class="text-white">
                <div class="mb-8 inline-flex items-center gap-3 rounded-full border border-white/10 bg-white/10 px-4 py-2 text-sm text-slate-200 shadow-soft backdrop-blur-xl">
                    <span class="h-2 w-2 rounded-full bg-emeraldFinance shadow-[0_0_0_6px_rgba(16,185,129,0.18)]"></span>
                    Secure MySQL Connected FinTech Portal
                </div>
                <h1 class="max-w-3xl text-4xl font-black tracking-tight sm:text-5xl lg:text-6xl">
                    Smart Secure Banking Management System
                </h1>
                <p class="mt-5 max-w-2xl text-lg leading-8 text-slate-300">
                    A premium responsive admin and agent frontend mapped directly to Admins, Customers, Accounts, Transactions, Loans and ATM_Cards.
                </p>
                <div class="mt-8 grid max-w-2xl gap-4 sm:grid-cols-3">
                    <div class="rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur-xl">
                        <p class="text-2xl font-black text-white">SPA</p>
                        <p class="mt-1 text-sm text-slate-300">Vanilla JS tabs</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur-xl">
                        <p class="text-2xl font-black text-emerald-300">Live</p>
                        <p class="mt-1 text-sm text-slate-300">PHP API calls</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur-xl">
                        <p class="text-2xl font-black text-indigo-200">SQL</p>
                        <p class="mt-1 text-sm text-slate-300">Schema aligned</p>
                    </div>
                </div>
            </div>

            <form id="login-form" class="glass-panel rounded-[2rem] border border-white/70 p-6 shadow-premium sm:p-8" autocomplete="on">
                <div class="mb-7 flex items-center gap-4">
                    <div class="grid h-14 w-14 place-items-center rounded-2xl bg-navy text-lg font-black text-white shadow-soft">SB</div>
                    <div>
                        <h2 class="text-2xl font-black text-slate-950">Admin Login</h2>
                        <p class="text-sm text-slate-500">Use your Admins table credentials</p>
                    </div>
                </div>
                <label class="mb-2 block text-sm font-bold text-slate-700" for="login-username">Username</label>
                <input id="login-username" name="username" value="admin_sarah" class="mb-4 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3.5 font-semibold outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" required>
                <label class="mb-2 block text-sm font-bold text-slate-700" for="login-password">Password</label>
                <div class="relative mb-5">
                    <input id="login-password" name="password" value="123456" type="password" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3.5 pr-24 font-semibold outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" required>
                    <button type="button" class="password-toggle absolute right-2 top-1/2 -translate-y-1/2 rounded-xl px-3 py-2 text-xs font-extrabold text-indigo-700 hover:bg-indigo-50" data-target="login-password">SHOW</button>
                </div>
                <button class="w-full rounded-2xl bg-navy px-5 py-4 text-sm font-black uppercase tracking-wide text-white shadow-soft transition hover:-translate-y-0.5 hover:bg-indigo-900 focus:outline-none focus:ring-4 focus:ring-indigo-200" type="submit">
                    Enter Management Portal
                </button>
                <p class="mt-5 rounded-2xl bg-slate-100 p-4 text-sm leading-6 text-slate-600">
                    Demo login: <strong>admin_sarah</strong>, password <strong>123456</strong>. This checks the existing MD5 value from your SQL Admins table.
                </p>
            </form>
        </div>
    </section>

    <section id="app-shell" class="hidden min-h-screen bg-slate-100">
        <div id="sidebar-overlay" class="fixed inset-0 z-30 hidden bg-slate-950/50 lg:hidden"></div>
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-80 -translate-x-full bg-navy p-5 text-white shadow-premium transition lg:translate-x-0">
            <div class="flex h-full flex-col">
                <div class="mb-8 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="grid h-12 w-12 place-items-center rounded-2xl bg-white text-sm font-black text-navy">SB</div>
                        <div>
                            <h2 class="text-lg font-black">Smart Bank</h2>
                            <p class="text-xs font-medium text-slate-400">Secure MySQL Portal</p>
                        </div>
                    </div>
                    <button id="close-sidebar" class="rounded-xl p-2 text-slate-300 hover:bg-white/10 lg:hidden" type="button">✕</button>
                </div>

                <nav class="space-y-2" aria-label="Main Navigation">
                    <button class="nav-link active flex w-full items-center gap-3 rounded-2xl border border-transparent px-4 py-3 text-left text-sm font-bold text-slate-300 transition hover:bg-white/10" data-view="admin-dashboard" type="button">▣ Admin Dashboard</button>
                    <button class="nav-link flex w-full items-center gap-3 rounded-2xl border border-transparent px-4 py-3 text-left text-sm font-bold text-slate-300 transition hover:bg-white/10" data-view="customer-agent" type="button">◈ Customer & Agent</button>
                    <button class="nav-link flex w-full items-center gap-3 rounded-2xl border border-transparent px-4 py-3 text-left text-sm font-bold text-slate-300 transition hover:bg-white/10" data-view="ledger" type="button">☰ Statement Ledger</button>
                    <button class="nav-link flex w-full items-center gap-3 rounded-2xl border border-transparent px-4 py-3 text-left text-sm font-bold text-slate-300 transition hover:bg-white/10" data-view="data-map" type="button">◎ Schema Mapping</button>
                </nav>

                <div class="mt-auto rounded-3xl border border-white/10 bg-white/10 p-4 backdrop-blur-xl">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-slate-400">Signed in</p>
                    <p id="admin-name" class="mt-2 text-base font-black text-white">Admin</p>
                    <p id="admin-username" class="text-sm text-slate-400">admin</p>
                    <button id="logout-btn" class="mt-4 w-full rounded-2xl bg-red-500/15 px-4 py-3 text-sm font-black text-red-100 transition hover:bg-red-500/25" type="button">Logout</button>
                </div>
            </div>
        </aside>

        <main class="min-h-screen lg:pl-80">
            <header class="sticky top-0 z-20 border-b border-slate-200/80 bg-white/80 px-4 py-4 backdrop-blur-xl sm:px-6 lg:px-8">
                <div class="flex items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <button id="open-sidebar" class="rounded-2xl border border-slate-200 bg-white p-3 text-slate-700 shadow-sm lg:hidden" type="button">☰</button>
                        <div>
                            <p class="text-xs font-black uppercase tracking-[0.25em] text-indigo-600">FinTech Corporate Premium</p>
                            <h1 id="page-title" class="text-xl font-black text-slate-950 sm:text-2xl">Admin Dashboard</h1>
                        </div>
                    </div>
                    <button id="refresh-btn" class="rounded-2xl bg-navy px-4 py-3 text-xs font-black uppercase tracking-wide text-white shadow-soft transition hover:-translate-y-0.5 hover:bg-indigo-900" type="button">Refresh Data</button>
                </div>
            </header>

            <div class="p-4 sm:p-6 lg:p-8">
                <section id="view-admin-dashboard" class="view-section fade-in space-y-6">
                    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" id="stats-grid"></div>

                    <div class="grid gap-6 xl:grid-cols-[1.25fr_0.75fr]">
                        <article class="rounded-[1.75rem] border border-slate-200 bg-white p-5 shadow-soft">
                            <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <h2 class="text-xl font-black text-slate-950">Customer Management</h2>
                                    <p class="mt-1 text-sm text-slate-500">Customer demographics plus editable contact details, Query B aligned.</p>
                                </div>
                                <button id="new-customer-btn" class="rounded-2xl bg-indigo-600 px-4 py-3 text-sm font-black text-white shadow-soft transition hover:bg-indigo-700" type="button">+ New Customer</button>
                            </div>
                            <div class="mb-4 flex flex-col gap-3 sm:flex-row">
                                <input id="customer-search" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm font-semibold outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" placeholder="Search customers by name, email, CNIC or phone">
                            </div>
                            <div class="overflow-x-auto rounded-2xl border border-slate-200">
                                <table class="min-w-[980px] w-full text-left text-sm">
                                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                                        <tr>
                                            <th class="px-4 py-3">Customer</th>
                                            <th class="px-4 py-3">Email</th>
                                            <th class="px-4 py-3">Phone</th>
                                            <th class="px-4 py-3">National ID</th>
                                            <th class="px-4 py-3">Address</th>
                                            <th class="px-4 py-3">DOB</th>
                                            <th class="px-4 py-3 text-right">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="customers-body" class="divide-y divide-slate-100"></tbody>
                                </table>
                            </div>
                        </article>

                        <article class="rounded-[1.75rem] border border-slate-200 bg-white p-5 shadow-soft">
                            <div class="mb-5">
                                <h2 class="text-xl font-black text-slate-950">Loan Approval Panel</h2>
                                <p class="mt-1 text-sm text-slate-500">Pending loans from Query D.</p>
                            </div>
                            <div id="loans-panel" class="space-y-3"></div>
                        </article>
                    </div>

                    <article class="rounded-[1.75rem] border border-slate-200 bg-white p-5 shadow-soft">
                        <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                            <div>
                                <h2 class="text-xl font-black text-slate-950">ATM Cards Audit Log</h2>
                                <p class="mt-1 text-sm text-slate-500">Cardholder, account, masked card, expiry and status from Query E.</p>
                            </div>
                        </div>
                        <div class="overflow-x-auto rounded-2xl border border-slate-200">
                            <table class="min-w-[760px] w-full text-left text-sm">
                                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                                    <tr>
                                        <th class="px-4 py-3">Cardholder</th>
                                        <th class="px-4 py-3">Account Number</th>
                                        <th class="px-4 py-3">Masked Card</th>
                                        <th class="px-4 py-3">Expiry</th>
                                        <th class="px-4 py-3">Status</th>
                                        <th class="px-4 py-3 text-right">Update</th>
                                    </tr>
                                </thead>
                                <tbody id="cards-body" class="divide-y divide-slate-100"></tbody>
                            </table>
                        </div>
                    </article>
                </section>

                <section id="view-customer-agent" class="view-section hidden fade-in space-y-6">
                    <article class="rounded-[1.75rem] border border-slate-200 bg-white p-5 shadow-soft">
                        <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h2 class="text-xl font-black text-slate-950">Account Summary</h2>
                                <p class="mt-1 text-sm text-slate-500">Account cards reflect Query A, customer plus account join.</p>
                            </div>
                            <button id="new-account-btn" class="rounded-2xl bg-emerald-600 px-4 py-3 text-sm font-black text-white shadow-soft transition hover:bg-emerald-700" type="button">+ Create Account</button>
                        </div>
                        <div id="account-cards" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4"></div>
                    </article>

                    <div class="grid gap-6 xl:grid-cols-[0.86fr_1.14fr]">
                        <article class="rounded-[1.75rem] border border-slate-200 bg-white p-5 shadow-soft">
                            <div class="mb-5">
                                <h2 class="text-xl font-black text-slate-950">Funds Transfer Widget</h2>
                                <p class="mt-1 text-sm text-slate-500">Two-step confirmation models deduction, ledger log, credit and recipient ledger log.</p>
                            </div>
                            <div class="mb-5 grid grid-cols-2 gap-3 text-xs font-black uppercase tracking-wide">
                                <div id="transfer-step-1" class="rounded-2xl bg-indigo-600 px-4 py-3 text-center text-white">Step 1, Validate</div>
                                <div id="transfer-step-2" class="rounded-2xl bg-slate-100 px-4 py-3 text-center text-slate-500">Step 2, Confirm</div>
                            </div>
                            <form id="transfer-form" class="space-y-4">
                                <div>
                                    <label class="mb-2 block text-sm font-bold text-slate-700" for="source-account">Source Account</label>
                                    <select id="source-account" name="source_account" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 font-semibold outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" required></select>
                                </div>
                                <div>
                                    <label class="mb-2 block text-sm font-bold text-slate-700" for="recipient-account">Recipient Account Number</label>
                                    <input id="recipient-account" name="recipient_account" placeholder="ACC30032026" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 font-semibold outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" required>
                                </div>
                                <div>
                                    <label class="mb-2 block text-sm font-bold text-slate-700" for="transfer-amount">Transfer Amount</label>
                                    <input id="transfer-amount" name="amount" type="number" min="0.01" step="0.01" placeholder="200.00" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 font-semibold outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" required>
                                </div>
                                <button id="prepare-transfer-btn" class="w-full rounded-2xl bg-navy px-5 py-4 text-sm font-black uppercase tracking-wide text-white shadow-soft transition hover:bg-indigo-900" type="submit">Prepare Secure Transfer</button>
                            </form>
                            <div id="transfer-confirmation" class="mt-5 hidden rounded-3xl border border-indigo-100 bg-indigo-50 p-4">
                                <h3 class="font-black text-slate-950">Confirm Transaction Sequence</h3>
                                <ol class="mt-3 space-y-2 text-sm text-slate-600">
                                    <li>1. Deduct balance from sender account.</li>
                                    <li>2. Insert Transfer_Sent record into Transactions.</li>
                                    <li>3. Add balance to recipient account.</li>
                                    <li>4. Insert Transfer_Received record into Transactions.</li>
                                </ol>
                                <button id="confirm-transfer-btn" class="mt-4 w-full rounded-2xl bg-emerald-600 px-5 py-4 text-sm font-black uppercase tracking-wide text-white shadow-soft transition hover:bg-emerald-700" type="button">Confirm Transfer</button>
                            </div>
                        </article>

                        <article class="rounded-[1.75rem] border border-slate-200 bg-white p-5 shadow-soft">
                            <div class="mb-5">
                                <h2 class="text-xl font-black text-slate-950">Deposit & Withdrawal Operations</h2>
                                <p class="mt-1 text-sm text-slate-500">Amount validations mirror MySQL CHECK amount &gt; 0.00 and balance &gt;= 0.00.</p>
                            </div>
                            <div class="grid gap-4 md:grid-cols-2">
                                <form id="deposit-form" class="rounded-3xl border border-emerald-100 bg-emerald-50 p-4">
                                    <h3 class="mb-4 font-black text-emerald-900">Deposit</h3>
                                    <select name="account_number" class="account-select mb-3 w-full rounded-2xl border border-emerald-200 bg-white px-4 py-3 font-semibold outline-none focus:ring-4 focus:ring-emerald-100" required></select>
                                    <input name="amount" type="number" min="0.01" step="0.01" placeholder="Amount" class="mb-3 w-full rounded-2xl border border-emerald-200 bg-white px-4 py-3 font-semibold outline-none focus:ring-4 focus:ring-emerald-100" required>
                                    <button class="w-full rounded-2xl bg-emerald-600 px-4 py-3 text-sm font-black text-white hover:bg-emerald-700" type="submit">Record Deposit</button>
                                </form>
                                <form id="withdraw-form" class="rounded-3xl border border-red-100 bg-red-50 p-4">
                                    <h3 class="mb-4 font-black text-red-900">Withdrawal</h3>
                                    <select name="account_number" class="account-select mb-3 w-full rounded-2xl border border-red-200 bg-white px-4 py-3 font-semibold outline-none focus:ring-4 focus:ring-red-100" required></select>
                                    <input name="amount" type="number" min="0.01" step="0.01" placeholder="Amount" class="mb-3 w-full rounded-2xl border border-red-200 bg-white px-4 py-3 font-semibold outline-none focus:ring-4 focus:ring-red-100" required>
                                    <button class="w-full rounded-2xl bg-red-600 px-4 py-3 text-sm font-black text-white hover:bg-red-700" type="submit">Record Withdrawal</button>
                                </form>
                            </div>
                        </article>
                    </div>
                </section>

                <section id="view-ledger" class="view-section hidden fade-in space-y-6">
                    <article class="rounded-[1.75rem] border border-slate-200 bg-white p-5 shadow-soft">
                        <div class="mb-5 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                            <div>
                                <h2 class="text-xl font-black text-slate-950">Statement & Ledger Table</h2>
                                <p class="mt-1 text-sm text-slate-500">Formatted chronological account statement from Query C.</p>
                            </div>
                            <form id="statement-form" class="flex flex-col gap-3 sm:flex-row">
                                <select id="statement-account" class="min-w-[260px] rounded-2xl border border-slate-200 bg-white px-4 py-3 font-semibold outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" required></select>
                                <button class="rounded-2xl bg-navy px-5 py-3 text-sm font-black text-white shadow-soft hover:bg-indigo-900" type="submit">Load Statement</button>
                            </form>
                        </div>
                        <div class="overflow-x-auto rounded-2xl border border-slate-200">
                            <table class="min-w-[760px] w-full text-left text-sm">
                                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                                    <tr>
                                        <th class="px-4 py-3">Transaction ID</th>
                                        <th class="px-4 py-3">Type</th>
                                        <th class="px-4 py-3">Amount</th>
                                        <th class="px-4 py-3">Counterpart Account</th>
                                        <th class="px-4 py-3">Date & Time</th>
                                    </tr>
                                </thead>
                                <tbody id="statement-body" class="divide-y divide-slate-100"></tbody>
                            </table>
                        </div>
                    </article>

                    <article class="rounded-[1.75rem] border border-slate-200 bg-white p-5 shadow-soft">
                        <h2 class="mb-4 text-xl font-black text-slate-950">Recent System Transactions</h2>
                        <div class="overflow-x-auto rounded-2xl border border-slate-200">
                            <table class="min-w-[880px] w-full text-left text-sm">
                                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                                    <tr>
                                        <th class="px-4 py-3">ID</th>
                                        <th class="px-4 py-3">Account</th>
                                        <th class="px-4 py-3">Type</th>
                                        <th class="px-4 py-3">Amount</th>
                                        <th class="px-4 py-3">Counterpart</th>
                                        <th class="px-4 py-3">Date</th>
                                    </tr>
                                </thead>
                                <tbody id="recent-transactions-body" class="divide-y divide-slate-100"></tbody>
                            </table>
                        </div>
                    </article>
                </section>

                <section id="view-data-map" class="view-section hidden fade-in space-y-6">
                    <article class="rounded-[1.75rem] border border-slate-200 bg-white p-6 shadow-soft">
                        <h2 class="text-2xl font-black text-slate-950">Database to UI Mapping</h2>
                        <p class="mt-2 max-w-3xl text-sm leading-6 text-slate-500">Every major UI component is tied to your existing schema and query requirements. No extra database table is required.</p>
                        <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                            <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                                <h3 class="font-black text-slate-950">Admins</h3>
                                <p class="mt-2 text-sm text-slate-600">Login portal, session identity and secure admin actions.</p>
                            </div>
                            <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                                <h3 class="font-black text-slate-950">Customers</h3>
                                <p class="mt-2 text-sm text-slate-600">Customer management table, create customer modal and Query B edit flow.</p>
                            </div>
                            <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                                <h3 class="font-black text-slate-950">Accounts</h3>
                                <p class="mt-2 text-sm text-slate-600">Account cards, source account dropdowns, balances and statuses from Query A.</p>
                            </div>
                            <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                                <h3 class="font-black text-slate-950">Transactions</h3>
                                <p class="mt-2 text-sm text-slate-600">Deposit, withdrawal, transfer and Query C chronological statements.</p>
                            </div>
                            <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                                <h3 class="font-black text-slate-950">Loans</h3>
                                <p class="mt-2 text-sm text-slate-600">Pending loan approval panel and approve/reject actions from Query D.</p>
                            </div>
                            <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                                <h3 class="font-black text-slate-950">ATM_Cards</h3>
                                <p class="mt-2 text-sm text-slate-600">Audit log with masked card numbers and status badges from Query E.</p>
                            </div>
                        </div>
                        <div class="mt-6 rounded-3xl border border-amber-200 bg-amber-50 p-5 text-sm leading-6 text-amber-900">
                            <strong>Schema note:</strong> your Accounts table has Active, Suspended and Closed statuses only. Because there is no Pending status in the schema, the “Accounts Pending Approval” stat is displayed as zero and “Accounts Under Review” can be tracked using Suspended or Closed accounts.
                        </div>
                    </article>
                </section>
            </div>
        </main>
    </section>

    <div id="customer-modal" class="fixed inset-0 z-[70] hidden items-center justify-center bg-slate-950/60 p-4 backdrop-blur-sm">
        <form id="customer-form" class="max-h-[92vh] w-full max-w-3xl overflow-y-auto rounded-[2rem] bg-white p-6 shadow-premium">
            <div class="mb-5 flex items-center justify-between gap-4">
                <div>
                    <h2 id="customer-modal-title" class="text-2xl font-black text-slate-950">New Customer</h2>
                    <p class="text-sm text-slate-500">Register or update customer details.</p>
                </div>
                <button class="modal-close rounded-2xl bg-slate-100 px-4 py-2 font-black text-slate-600 hover:bg-slate-200" type="button">✕</button>
            </div>
            <input type="hidden" name="customer_id" id="customer-id">
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">First Name</label>
                    <input name="first_name" id="customer-first-name" class="w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" required>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">Last Name</label>
                    <input name="last_name" id="customer-last-name" class="w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" required>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">Email</label>
                    <input name="email" id="customer-email" type="email" class="w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" required>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">Phone</label>
                    <input name="phone_number" id="customer-phone" class="w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" required>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">National ID</label>
                    <input name="national_id" id="customer-national-id" class="w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" required>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">Date of Birth</label>
                    <input name="date_of_birth" id="customer-dob" type="date" class="w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" required>
                </div>
                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-bold text-slate-700">Address</label>
                    <textarea name="address" id="customer-address" rows="3" class="w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" required></textarea>
                </div>
            </div>
            <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <button class="modal-close rounded-2xl bg-slate-100 px-5 py-3 text-sm font-black text-slate-700 hover:bg-slate-200" type="button">Cancel</button>
                <button class="rounded-2xl bg-indigo-600 px-5 py-3 text-sm font-black text-white shadow-soft hover:bg-indigo-700" type="submit">Save Customer</button>
            </div>
        </form>
    </div>

    <div id="account-modal" class="fixed inset-0 z-[70] hidden items-center justify-center bg-slate-950/60 p-4 backdrop-blur-sm">
        <form id="account-form" class="w-full max-w-2xl rounded-[2rem] bg-white p-6 shadow-premium">
            <div class="mb-5 flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-black text-slate-950">Create Account</h2>
                    <p class="text-sm text-slate-500">Create Savings or Current account linked to a customer.</p>
                </div>
                <button class="modal-close rounded-2xl bg-slate-100 px-4 py-2 font-black text-slate-600 hover:bg-slate-200" type="button">✕</button>
            </div>
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">Customer</label>
                    <select id="account-customer" name="customer_id" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 font-semibold outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" required></select>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">Account Type</label>
                    <select name="account_type" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 font-semibold outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" required>
                        <option value="Savings">Savings</option>
                        <option value="Current">Current</option>
                    </select>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">Account Number</label>
                    <input id="new-account-number" name="account_number" placeholder="ACC40042026" class="w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" required>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">Opening Balance</label>
                    <input name="balance" type="number" min="0" step="0.01" placeholder="0.00" class="w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                </div>
            </div>
            <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <button class="modal-close rounded-2xl bg-slate-100 px-5 py-3 text-sm font-black text-slate-700 hover:bg-slate-200" type="button">Cancel</button>
                <button class="rounded-2xl bg-emerald-600 px-5 py-3 text-sm font-black text-white shadow-soft hover:bg-emerald-700" type="submit">Create Account</button>
            </div>
        </form>
    </div>

    <script src="assets/js/app.js"></script>
</body>
</html>
