<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscription Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900 font-sans p-4 md:p-10">

    <div class="max-w-5xl mx-auto">
        <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Subscription Dashboard</h1>
            <p class="text-gray-500 mt-2">Manage and monitor your active user subscriptions.</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="p-6 text-xs font-bold text-gray-400 uppercase tracking-widest">Date Added</th>
                        <th class="p-6 text-xs font-bold text-gray-400 uppercase tracking-widest">Email</th>
                        <th class="p-6 text-xs font-bold text-gray-400 uppercase tracking-widest">Duration</th>
                        <th class="p-6 text-xs font-bold text-gray-400 uppercase tracking-widest">Status</th>
                        <th class="p-6 text-xs font-bold text-gray-400 uppercase tracking-widest text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($subscriptions as $subscription)
                        <tr class="hover:bg-gray-50 transition-all duration-200">
                            <td class="p-6 text-sm font-medium text-gray-500">
                                {{ $subscription->created_at ? $subscription->created_at->format('M d, Y') : 'N/A' }}
                            </td>
                            <td class="p-6 text-sm font-semibold text-gray-900">{{ $subscription->email }}</td>
                            <td class="p-6 text-sm text-gray-600">{{ $subscription->duration_months }} Months</td>
                            <td class="p-6">
                                <span class="px-3 py-1 text-[10px] font-black uppercase tracking-widest rounded-full 
                                    {{ $subscription->status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                    {{ $subscription->status }}
                                </span>
                            </td>
                            <td class="p-6 text-center">
                                <form action="{{ route('subscriptions.destroy', $subscription->id) }}" method="POST" onsubmit="return confirm('Delete this record permanently?');">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-500 hover:text-rose-700 font-bold text-xs uppercase hover:underline">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-10 text-center text-gray-400 italic">No records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>