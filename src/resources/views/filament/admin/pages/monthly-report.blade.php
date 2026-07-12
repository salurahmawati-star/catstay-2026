<x-filament-panels::page>

    {{ $this->form }}

    <div class="grid grid-cols-4 gap-4 mt-6">

        <x-filament::section>

            <div class="text-3xl font-bold">
                {{ $this->totalCustomers }}
            </div>

            <div class="text-gray-500">
                Total Customer
            </div>

        </x-filament::section>

        <x-filament::section>

            <div class="text-3xl font-bold">
                {{ $this->totalCats }}
            </div>

            <div class="text-gray-500">
                Total Kucing
            </div>

        </x-filament::section>

        <x-filament::section>

            <div class="text-3xl font-bold">
                {{ $this->totalOrders }}
            </div>

            <div class="text-gray-500">
                Total Pesanan
            </div>

        </x-filament::section>

        <x-filament::section>

            <div class="text-3xl font-bold">
                Rp {{ number_format($this->totalIncome,0,',','.') }}
            </div>

            <div class="text-gray-500">
                Pendapatan
            </div>

        </x-filament::section>

    </div>

    <x-filament::section class="mt-8">

        <table class="w-full text-sm">

            <thead>

                <tr class="border-b">

                    <th class="text-left py-3">Order</th>
                    <th class="text-left">Customer</th>
                    <th class="text-left">Kucing</th>
                    <th class="text-left">Status</th>
                    <th class="text-right">Total</th>

                </tr>

            </thead>

            <tbody>

            @forelse($this->orders as $order)

                <tr class="border-b">

                    <td class="py-3">
                        {{ $order['order_number'] }}
                    </td>

                    <td>
                        {{ $order['user']['name'] ?? '-' }}
                    </td>

                    <td>
                        {{ $order['cat']['name'] ?? '-' }}
                    </td>

                    <td>
                        {{ ucfirst($order['status']) }}
                    </td>

                    <td class="text-right">

                        Rp {{ number_format($order['total_amount'],0,',','.') }}

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="5" class="text-center py-8">

                        Tidak ada data.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </x-filament::section>

</x-filament-panels::page>