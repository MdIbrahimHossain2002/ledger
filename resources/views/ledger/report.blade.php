<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ledger Report - {{ $account->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 text-white min-h-screen flex items-center justify-center p-4">

    <div class="max-w-lg w-full bg-gray-800 rounded-2xl shadow-2xl p-6">
        <h1 class="text-3xl font-bold text-center mb-6 text-blue-400">
            Ledger Report
        </h1>

        <div class="bg-gray-700 rounded-xl p-4 mb-4">
            <h2 class="text-xl font-semibold">{{ $account->name }}</h2>
            <p class="text-sm text-gray-300">Account ID: {{ $account->id }}</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-center">
            <div class="bg-green-700/30 border border-green-600 rounded-xl p-4">
                <h3 class="text-lg font-bold text-green-400">Total Debit</h3>
                <p class="text-2xl font-semibold mt-2">${{ number_format($totalDebit, 2) }}</p>
            </div>

            <div class="bg-red-700/30 border border-red-600 rounded-xl p-4">
                <h3 class="text-lg font-bold text-red-400">Total Credit</h3>
                <p class="text-2xl font-semibold mt-2">${{ number_format($totalCredit, 2) }}</p>
            </div>

            <div class="bg-blue-700/30 border border-blue-600 rounded-xl p-4">
                <h3 class="text-lg font-bold text-blue-400">Current Balance</h3>
                <p class="text-2xl font-semibold mt-2">${{ number_format($currentBalance, 2) }}</p>
            </div>
        </div>

        <div class="mt-6 text-center">
            <a href="/transactions/create" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-xl transition-all">
                ← Back to Home
            </a>
        </div>
    </div>

</body>
</html>