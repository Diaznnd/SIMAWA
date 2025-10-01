@extends('admin.layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Filters Section -->
        <div class="bg-[#D0E8DE] rounded-lg p-6 mb-8 flex justify-between items-center ">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold text-[#068b4b] ">Filters</h3>
            </div>
            <div class="flex flex-wrap gap-8">
                <!-- Date Filter -->
                <div class="flex items-center bg-white rounded-lg px-4 py-2 border">
                    <svg class="w-5 h-5 text-[#22C995] mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <input type="text" class="border-none outline-none bg-transparent" placeholder="Jan 1, 2025 - June 15, 2025" readonly>
                </div>
                
                <!-- Faculty Filter -->
                <div class="flex items-center bg-white rounded-lg px-4 py-2 border">
                    <svg class="w-5 h-5 text-[#22C995] mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                    <select class="border-none outline-none bg-transparent">
                        <option>All Faculty</option>
                        <option>Kedokteran</option>
                        <option>Pertanian</option>
                        <option>Sistem Informasi</option>
                        <option>Teknik Sipil</option>
                        <option>Farmasi</option>
                    </select>
                </div>
                
                <!-- Department Filter -->
                <div class="flex items-center bg-white rounded-lg px-4 py-2 border">
                    <svg class="w-5 h-5 text-[#22C995] mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                    <select class="border-none outline-none bg-transparent">
                        <option>All Department</option>
                        <option>Kedokteran</option>
                        <option>Pertanian</option>
                        <option>Sistem Informasi</option>
                        <option>Teknik Sipil</option>
                        <option>Farmasi</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Workshop Aktif -->
            <div class="bg-gradient-to-r from-[#D0E8DE] to-[#7CD957] rounded-lg p-6">
                <div class="text-center">
                    <div class="text-5xl font-bold text-gray-900 mb-2">14</div>
                    <div class="text-sm font-bold text-[#068b4b]">Total Workshop Aktif</div>
                </div>
            </div>
            
            <!-- Total Peserta Terdaftar -->
            <div class="bg-gradient-to-r from-[#D0E8DE] to-[#7CD957] rounded-lg p-6">
                <div class="text-center">
                    <div class="text-5xl font-bold text-gray-900 mb-2">204</div>
                    <div class="text-sm font-bold text-[#068b4b]">Total Peserta Terdaftar</div>
                </div>
            </div>
            
            <!-- Total Request -->
            <div class="bg-gradient-to-r from-[#D0E8DE] to-[#7CD957] rounded-lg p-6">
                <div class="text-center">
                    <div class="text-5xl font-bold text-gray-900 mb-2">40</div>
                    <div class="text-sm font-bold text-[#068b4b]">Total Request</div>
                </div>
            </div>
            
            <!-- Total User -->
            <div class="bg-gradient-to-r from-[#D0E8DE] to-[#7CD957] rounded-lg p-6">
                <div class="text-center">
                    <div class="text-5xl font-bold text-gray-900 mb-2">8840</div>
                    <div class="text-sm font-bold text-[#068b4b]">Total User</div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Trend Chart -->
            <div class="bg-[#D0E8DE] rounded-3xl py-6">
                    <div class="bg-[#8DCAAF] inline-block px-3 py-1 rounded-sm">
                        <h3 class="font-medium text-[#068b4b] pr-9">
                            Tren Jumlah Peserta Workshop
                        </h3>
                    </div>

                <div class="h-64 flex items-center justify-center">
                    <canvas id="trendChart" width="400" height="200"></canvas>
                </div>
            </div>
            
            <!-- Department Bar Chart -->
            <div class="bg-[#D0E8DE] rounded-3xl py-6">
                <div class="bg-[#8DCAAF] inline-block px-3 py-1 rounded-sm">
                        <h3 class="font-medium text-[#068b4b] pr-9">
                            Department Terbanyak Mengikuti Workshop
                        </h3>
                    </div>
                <div class="space-y-4 p-6">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-[#068b4b] w-32">Kedokteran</span>
                        <div class="flex-1 mx-4">
                            <div class="bg-gray-400 rounded-full h-6 relative">
                                <div class="bg-gray-600 h-6 rounded-full" style="width: 67%"></div>
                            </div>
                        </div>
                        <span class="text-sm font-medium text-gray-900 w-8">67</span>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-[#068b4b] w-32">Pertanian</span>
                        <div class="flex-1 mx-4">
                            <div class="bg-gray-400 rounded-full h-6 relative">
                                <div class="bg-gray-600 h-6 rounded-full" style="width: 53%"></div>
                            </div>
                        </div>
                        <span class="text-sm font-medium text-gray-900 w-8">53</span>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-[#068b4b] w-32">Sistem Informasi</span>
                        <div class="flex-1 mx-4">
                            <div class="bg-gray-400 rounded-full h-6 relative">
                                <div class="bg-gray-600 h-6 rounded-full" style="width: 44%"></div>
                            </div>
                        </div>
                        <span class="text-sm font-medium text-gray-900 w-8">44</span>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-[#068b4b] w-32">Teknik Sipil</span>
                        <div class="flex-1 mx-4">
                            <div class="bg-gray-400 rounded-full h-6 relative">
                                <div class="bg-gray-600 h-6 rounded-full" style="width: 27%"></div>
                            </div>
                        </div>
                        <span class="text-sm font-medium text-gray-900 w-8">27</span>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-[#068b4b] w-32">Farmasi</span>
                        <div class="flex-1 mx-4">
                            <div class="bg-gray-400 rounded-full h-6 relative">
                                <div class="bg-gray-600 h-6 rounded-full" style="width: 15%"></div>
                            </div>
                        </div>
                        <span class="text-sm font-medium text-gray-900 w-8">15</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Simple line chart using Canvas
document.addEventListener('DOMContentLoaded', function() {
    const canvas = document.getElementById('trendChart');
    const ctx = canvas.getContext('2d');
    
    // Sample data points for the trend line
    const dataPoints = [
        {x: 50, y: 150},
        {x: 100, y: 120},
        {x: 150, y: 100},
        {x: 200, y: 140},
        {x: 250, y: 110},
        {x: 300, y: 160},
        {x: 350, y: 80}
    ];
    
    // Clear canvas and draw the line chart
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    ctx.strokeStyle = '#374151';
    ctx.lineWidth = 2;
    
    ctx.beginPath();
    ctx.moveTo(dataPoints[0].x, dataPoints[0].y);
    
    for (let i = 1; i < dataPoints.length; i++) {
        ctx.lineTo(dataPoints[i].x, dataPoints[i].y);
    }
    
    ctx.stroke();
});
</script>
@endsection