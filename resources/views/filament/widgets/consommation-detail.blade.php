<div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
    @php $stats = $this->getStats(); @endphp

    <!-- Total -->
    <div class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
        <div class="text-sm font-medium text-gray-600 dark:text-gray-400">
            Total Réservations
        </div>
        <div class="mt-2 flex items-baseline gap-2">
            <span class="text-3xl font-bold text-gray-900 dark:text-white">
                {{ $stats['total'] }}
            </span>
            <span class="text-xs text-gray-500">Ce mois</span>
        </div>
    </div>

    <!-- Confirmées -->
    <div class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
        <div class="text-sm font-medium text-green-600 dark:text-green-400">
            ✓ Confirmées
        </div>
        <div class="mt-2">
            <span class="text-3xl font-bold text-green-600 dark:text-green-400">
                {{ $stats['confirme'] }}
            </span>
            <div class="mt-2 w-full bg-gray-200 rounded-full h-2 dark:bg-gray-700">
                <div class="bg-green-600 h-2 rounded-full" style="width: {{ $stats['tauxConfirmation'] }}%"></div>
            </div>
            <span class="text-xs text-gray-500 mt-1 block">{{ $stats['tauxConfirmation'] }}%</span>
        </div>
    </div>

    <!-- En attente -->
    <div class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
        <div class="text-sm font-medium text-yellow-600 dark:text-yellow-400">
            ⏳ En attente
        </div>
        <div class="mt-2">
            <span class="text-3xl font-bold text-yellow-600 dark:text-yellow-400">
                {{ $stats['en_attente'] }}
            </span>
        </div>
    </div>

    <!-- Rejetées -->
    <div class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
        <div class="text-sm font-medium text-red-600 dark:text-red-400">
            ✗ Rejetées
        </div>
        <div class="mt-2">
            <span class="text-3xl font-bold text-red-600 dark:text-red-400">
                {{ $stats['rejetee'] }}
            </span>
            <div class="mt-2 w-full bg-gray-200 rounded-full h-2 dark:bg-gray-700">
                <div class="bg-red-600 h-2 rounded-full" style="width: {{ $stats['tauxRejet'] }}%"></div>
            </div>
            <span class="text-xs text-gray-500 mt-1 block">{{ $stats['tauxRejet'] }}%</span>
        </div>
    </div>

    <!-- Complétées -->
    <div class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
        <div class="text-sm font-medium text-blue-600 dark:text-blue-400">
            ✓ Complétées
        </div>
        <div class="mt-2">
            <span class="text-3xl font-bold text-blue-600 dark:text-blue-400">
                {{ $stats['completee'] }}
            </span>
            <div class="mt-2 w-full bg-gray-200 rounded-full h-2 dark:bg-gray-700">
                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $stats['tauxCompletion'] }}%"></div>
            </div>
            <span class="text-xs text-gray-500 mt-1 block">{{ $stats['tauxCompletion'] }}%</span>
        </div>
    </div>
</div>
