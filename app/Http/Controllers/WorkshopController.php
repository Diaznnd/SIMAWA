<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WorkshopController extends Controller
{
    public function index()
    {
        // Data workshop statis untuk demo - ganti dengan query database
        $workshops = [
            [
                'id' => 1,
                'title' => 'Pengenalan Generative AI',
                'time' => '09:00 - 12:00 WIB',
                'date' => 'Senin, 6 Oktober 2025',
                'location' => 'Lantai 5 Aula Perpustakaan Unand',
                'image' => null, // Will use default chart visualization
                'type' => 'visualization'
            ],
            [
                'id' => 2,
                'title' => 'Pelatihan Tools Visualisasi Data',
                'time' => '09:00 - 12:00 WIB',
                'date' => 'Sabtu, 20 September 2025',
                'location' => 'Lantai 5 Aula Perpustakaan Unand',
                'image' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=400&h=250&fit=crop&crop=center',
                'type' => 'meeting'
            ],
            [
                'id' => 3,
                'title' => 'Pelatihan Tools Visualisasi Data',
                'time' => '09:00 - 12:00 WIB',
                'date' => 'Sabtu, 20 September 2025',
                'location' => 'Lantai 5 Aula Perpustakaan Unand',
                'image' => null,
                'type' => 'github'
            ],
            [
                'id' => 4,
                'title' => 'Pelatihan Tools Visualisasi Data',
                'time' => '09:00 - 12:00 WIB',
                'date' => 'Sabtu, 20 September 2025',
                'location' => 'Lantai 5 Aula Perpustakaan Unand',
                'image' => null,
                'type' => 'mendeley'
            ],
            [
                'id' => 5,
                'title' => 'Pelatihan Tools Visualisasi Data',
                'time' => '09:00 - 12:00 WIB',
                'date' => 'Sabtu, 20 September 2025',
                'location' => 'Lantai 5 Aula Perpustakaan Unand',
                'image' => null,
                'type' => 'search'
            ],
            [
                'id' => 6,
                'title' => 'Pelatihan Generative AI',
                'time' => '09:00 - 12:00 WIB',
                'date' => 'Sabtu, 20 September 2025',
                'location' => 'Lantai 5 Aula Perpustakaan Unand',
                'image' => null,
                'type' => 'ai'
            ],
            [
                'id' => 7,
                'title' => 'Pelatihan Tools Visualisasi Data',
                'time' => '09:00 - 12:00 WIB',
                'date' => 'Sabtu, 20 September 2025',
                'location' => 'Lantai 5 Aula Perpustakaan Unand',
                'image' => 'https://images.unsplash.com/photo-1517048676732-d65bc937f952?w=400&h=250&fit=crop&crop=center',
                'type' => 'university'
            ],
            [
                'id' => 8,
                'title' => 'Pelatihan Tools Visualisasi Data',
                'time' => '09:00 - 12:00 WIB',
                'date' => 'Sabtu, 20 September 2025',
                'location' => 'Lantai 5 Aula Perpustakaan Unand',
                'image' => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?w=400&h=250&fit=crop&crop=center',
                'type' => 'group'
            ],
            [
                'id' => 9,
                'title' => 'Microsoft Outlook Training',
                'time' => '09:00 - 12:00 WIB',
                'date' => 'Sabtu, 20 September 2025',
                'location' => 'Lantai 5 Aula Perpustakaan Unand',
                'image' => null,
                'type' => 'outlook'
            ]
        ];

        return view('admin.workshop.index', compact('workshops'));
    }

    public function create()
    {
        return view('admin.workshop.create');
    }

    public function store(Request $request)
    {
         // Validasi data workshop

        $request->validate([

            'title' => 'required|max:255',

            'description' => 'required',

            'speaker' => 'nullable|string|max:255',

            'location' => 'required|max:255',

            'max_participants' => 'required|integer|min:1',

            'date' => 'required|date|after_or_equal:today',

            'time' => 'required',

            'materials' => 'nullable|array',

            'materials.*' => 'string|max:255',

            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'

        ]);



        try {

            $workshopData = $request->only([

                'title', 'description', 'speaker', 'location', 

                'max_participants', 'date', 'time'

            ]);



            // Handle file upload

            if ($request->hasFile('cover_image')) {

                $file = $request->file('cover_image');

                $fileName = time() . '_' . $file->getClientOriginalName();

                $file->move(public_path('uploads/workshops'), $fileName);

                $workshopData['cover_image'] = 'uploads/workshops/' . $fileName;

            }



            // Handle materials (convert array to JSON)

            if ($request->has('materials')) {

                $materials = array_filter($request->materials); // Remove empty values

                $workshopData['materials'] = json_encode($materials);

            }



            // Simpan ke database (uncomment when model ready)

            // $workshop = Workshop::create($workshopData);



            return redirect()->route('workshop.index')->with('success', 'Workshop berhasil ditambahkan!');



        } catch (\Exception $e) {

            return redirect()->back()

                ->withInput()

                ->withErrors(['error' => 'Terjadi kesalahan saat menyimpan workshop. Silakan coba lagi.']);

        }
    }

    public function show($id)
    {       // Untuk demo, gunakan data statis. Ganti dengan query database yang sebenarnya

        // $workshop = Workshop::findOrFail($id);

        

        // Data workshop statis untuk demo

        $workshops = [
            1 => [
                'id' => 1,
                'title' => 'Pengenalan Generative AI',
                'description' => 'Workshop ini dirancang untuk memberikan pemahaman dasar mengenai Generative AI, termasuk konsep, teknologi di baliknya, serta aplikasinya dalam berbagai bidang. Peserta akan mendapatkan teori sekaligus praktik untuk mengembangkan ide kreatif menggunakan AI.',
                'speaker' => 'Hasdi Putra, M.T - Dosen Sistem Informasi Universitas Andalas',
                'location' => 'Lantai 5 Aula Perpustakaan UNAND',
                'date' => 'Sabtu, 20 September 2025',
                'time' => '09:00 - 12:00 WIB',
                'max_participants' => 100,
                'current_participants' => 80,
                'materials' => [
                    'Konsep Dasar Generative AI dan Sejarahnya',
                    'Berbagai Model Generative AI (GANs, VAEs, Transformers)',
                    'Aplikasi Generative AI dalam Industri Kreatif dan Teknologi',
                    'Praktik Membuat Konten dengan Tools AI (Contoh: ChatGPT, Midjourney)',
                    'Etika dan Tantangan dalam Pengembangan Generative AI'
                ],


                'cover_image' => null,

                'status' => 'published'

            ],

            // Tambah workshop lainnya sesuai kebutuhan

        ];

        

        $workshop = $workshops[$id] ?? $workshops[1]; // Default ke workshop pertama jika tidak ditemukan

        

        return view('admin.workshop.detail', compact('workshop'));

    }

    public function edit($id)
    {
       // Untuk demo, gunakan data statis. Ganti dengan query database yang sebenarnya

        // $workshop = Workshop::findOrFail($id);

        

        // Data workshop statis untuk demo

        $workshops = [
            1 => [
                'id' => 1,
                'title' => 'Pengenalan Generative AI',
                'description' => 'Workshop ini dirancang untuk memberikan pemahaman dasar mengenai Generative AI, termasuk konsep, teknologi di baliknya, serta aplikasinya dalam berbagai bidang. Peserta akan mendapatkan teori sekaligus praktik untuk mengembangkan ide kreatif menggunakan AI.',
                'speaker' => 'Hasdi Putra, M.T - Dosen Sistem Informasi Universitas Andalas',
                'location' => 'Lantai 5 Aula Perpustakaan UNAND',
                'date' => '2025-09-20',
                'time' => '09.00 - 12.00',
                'max_participants' => 80,
                'current_participants' => 65,
                'materials' => [
                    'Konsep Dasar Generative AI',
                    'Jenis AI', 
                    'Pemanfaatan AI'
                ],

                'cover_image' => null, // atau path ke gambar jika ada

                'status' => 'published'

            ],

            // Tambah workshop lainnya sesuai kebutuhan

        ];

        

        $workshop = $workshops[$id] ?? $workshops[1]; // Default ke workshop pertama jika tidak ditemukan

        

        // Cek authorization - hanya creator atau admin yang bisa edit

        // if (auth()->user()->id !== $workshop->created_by && !auth()->user()->isAdmin()) {

        //     abort(403, 'Unauthorized to edit this workshop.');

        // }

        

        return view('admin.workshop.edit', compact('workshop'));
    }

public function participants($id)
    {
        // Untuk demo, gunakan data statis. Ganti dengan query database yang sebenarnya
        // $workshop = Workshop::with('participants')->findOrFail($id);
        
        $workshop = [
            'id' => $id,
            'title' => 'Pengenalan Generative AI',
            'date' => 'Sabtu, 20 September 2025',
            'time' => '09:00 - 12:00 WIB',
            'location' => 'Lantai 5 Aula Perpustakaan UNAND'
        ];

        // Data peserta statis untuk demo
        $participants = [
            [
                'name' => 'Taylor Swift',
                'email' => '2311522051_swift@student.unand.ac.id',
                'department' => 'Sistem Informasi',
                'faculty' => 'Teknologi Informasi',
                'workshop_title' => 'Pelatihan Generative AI',
                'registration_date' => '10:05 WIB, 13 September 2025'
            ],
            [
                'name' => 'Taylor Swift',
                'email' => '2311522051_swift@student.unand.ac.id',
                'department' => 'Sistem Informasi',
                'faculty' => 'Teknologi Informasi',
                'workshop_title' => 'Pelatihan Generative AI',
                'registration_date' => '10:05 WIB, 13 September 2025'
            ],
            [
                'name' => 'Taylor Swift',
                'email' => '2311522051_swift@student.unand.ac.id',
                'department' => 'Sistem Informasi',
                'faculty' => 'Teknologi Informasi',
                'workshop_title' => 'Pelatihan Generative AI',
                'registration_date' => '10:05 WIB, 13 September 2025'
            ],
            [
                'name' => 'Taylor Swift',
                'email' => '2311522051_swift@student.unand.ac.id',
                'department' => 'Sistem Informasi',
                'faculty' => 'Teknologi Informasi',
                'workshop_title' => 'Pelatihan Generative AI',
                'registration_date' => '10:05 WIB, 13 September 2025'
            ],
            [
                'name' => 'Taylor Swift',
                'email' => '2311522051_swift@student.unand.ac.id',
                'department' => 'Sistem Informasi',
                'faculty' => 'Teknologi Informasi',
                'workshop_title' => 'Pelatihan Generative AI',
                'registration_date' => '10:05 WIB, 13 September 2025'
            ],
            [
                'name' => 'Taylor Swift',
                'email' => '2311522051_swift@student.unand.ac.id',
                'department' => 'Sistem Informasi',
                'faculty' => 'Teknologi Informasi',
                'workshop_title' => 'Pelatihan Generative AI',
                'registration_date' => '10:05 WIB, 13 September 2025'
            ],
            [
                'name' => 'Taylor Swift',
                'email' => '2311522051_swift@student.unand.ac.id',
                'department' => 'Sistem Informasi',
                'faculty' => 'Teknologi Informasi',
                'workshop_title' => 'Pelatihan Generative AI',
                'registration_date' => '10:05 WIB, 13 September 2025'
            ],
            [
                'name' => 'Taylor Swift',
                'email' => '2311522051_swift@student.unand.ac.id',
                'department' => 'Sistem Informasi',
                'faculty' => 'Teknologi Informasi',
                'workshop_title' => 'Pelatihan Generative AI',
                'registration_date' => '10:05 WIB, 13 September 2025'
            ]
        ];

        // Calculate statistics
        $faculties = array_column($participants, 'faculty');
        $departments = array_column($participants, 'department');
        
        $topFaculty = count($faculties) > 0 ? array_count_values($faculties) : [];
        $topDepartment = count($departments) > 0 ? array_count_values($departments) : [];
        
        $topFaculty = !empty($topFaculty) ? array_keys($topFaculty, max($topFaculty))[0] : 'Teknologi Informasi';
        $topDepartment = !empty($topDepartment) ? array_keys($topDepartment, max($topDepartment))[0] : 'Sistem Informasi';

        return view('Admin.workshop.participants', compact('workshop', 'participants', 'topFaculty', 'topDepartment'));
    }


     public function exportParticipants($id)
    {
        // Untuk implementasi nyata dengan Excel export
        // $workshop = Workshop::with('participants.user')->findOrFail($id);
        
        try {
            // Generate Excel file
            // return Excel::download(new WorkshopParticipantsExport($workshop), 
            //     'peserta-workshop-' . Str::slug($workshop->title) . '-' . now()->format('Y-m-d') . '.xlsx'
            // );
            
            // For demo, return JSON response
            return response()->json([
                'status' => 'success',
                'message' => 'Export berhasil! File akan diunduh...',
                'filename' => 'peserta-workshop-generative-ai-' . date('Y-m-d') . '.xlsx'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat export data.'
            ], 500);
        }
    }

    public function importParticipants(Request $request, $id)
    {
        $request->validate([
            'participants_file' => 'required|file|mimes:xlsx,xls,csv|max:2048'
        ]);

        try {
            // $workshop = Workshop::findOrFail($id);
            
            // Import dari Excel/CSV
            // Excel::import(new WorkshopParticipantsImport($workshop), $request->file('participants_file'));
            
            return redirect()->back()->with('success', 'Data peserta berhasil diimport!');
            
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Terjadi kesalahan saat import data.']);
        }
    }

    public function markAttendance(Request $request, $workshopId, $userId)
    {
        $request->validate([
            'attendance_status' => 'required|in:attended,absent'
        ]);

        try {
            // $workshop = Workshop::findOrFail($workshopId);
            // $user = User::findOrFail($userId);
            
            // Update attendance
            // $workshop->participants()->updateExistingPivot($userId, [
            //     'attendance_status' => $request->attendance_status
            // ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Status kehadiran berhasil diupdate.'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat update status kehadiran.'
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        // Validasi data workshop

        $request->validate([

            'title' => 'required|max:255',

            'description' => 'required',

            'speaker' => 'nullable|string|max:255',

            'location' => 'required|max:255',

            'max_participants' => 'required|integer|min:1',

            'date' => 'required|date|after_or_equal:today',

            'time' => 'required|string',

            'materials' => 'nullable|array',

            'materials.*' => 'string|max:255',

            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',

            'remove_image' => 'sometimes|boolean'

        ]);



        try {

            // Untuk implementasi nyata:

            // $workshop = Workshop::findOrFail($id);

            

            // Cek authorization

            // if (auth()->user()->id !== $workshop->created_by && !auth()->user()->isAdmin()) {

            //     return redirect()->back()->withErrors(['error' => 'Anda tidak memiliki izin untuk mengedit workshop ini.']);

            // }

            

            // Cek apakah masih bisa diedit (misalnya tidak boleh edit jika sudah mulai)

            // if ($workshop->date < now()->toDateString()) {

            //     return redirect()->back()->withErrors(['error' => 'Workshop yang sudah berlangsung tidak dapat diedit.']);

            // }



            $workshopData = $request->only([

                'title', 'description', 'speaker', 'location', 

                'max_participants', 'date', 'time'

            ]);



            // Handle cover image

            if ($request->hasFile('cover_image')) {

                // Delete old image if exists

                // if ($workshop->cover_image && file_exists(public_path('storage/' . $workshop->cover_image))) {

                //     unlink(public_path('storage/' . $workshop->cover_image));

                // }

                

                $file = $request->file('cover_image');

                $fileName = time() . '_' . $file->getClientOriginalName();

                $file->move(public_path('uploads/workshops'), $fileName);

                $workshopData['cover_image'] = 'uploads/workshops/' . $fileName;

            } elseif ($request->remove_image) {

                // Remove current image if requested

                // if ($workshop->cover_image && file_exists(public_path('storage/' . $workshop->cover_image))) {

                //     unlink(public_path('storage/' . $workshop->cover_image));

                // }

                $workshopData['cover_image'] = null;

            }



            // Handle materials (convert array to JSON)

            if ($request->has('materials')) {

                $materials = array_filter($request->materials); // Remove empty values

                $workshopData['materials'] = json_encode($materials);

            }



            // Validasi kuota peserta tidak boleh kurang dari peserta yang sudah terdaftar

            // if ($request->max_participants < $workshop->current_participants) {

            //     return redirect()->back()

            //         ->withInput()

            //         ->withErrors(['max_participants' => 'Kuota tidak boleh kurang dari jumlah peserta yang sudah terdaftar (' . $workshop->current_participants . ' orang).']);

            // }



            // Update ke database

            // $workshop->update($workshopData);



            return redirect()->route('admin.workshop.detail', $id)->with('success', 'Workshop berhasil diperbarui!');



        } catch (\Exception $e) {

            return redirect()->back()

                ->withInput()

                ->withErrors(['error' => 'Terjadi kesalahan saat memperbarui workshop. Silakan coba lagi.']);

        }
    }

    public function destroy($id)
    {
        try {

            // Untuk implementasi nyata:

            // $workshop = Workshop::findOrFail($id);

            // 

            // // Cek apakah user memiliki permission untuk menghapus

            // if (auth()->user()->id !== $workshop->created_by && !auth()->user()->hasRole('admin')) {

            //     return redirect()->back()->withErrors(['error' => 'Anda tidak memiliki izin untuk menghapus workshop ini.']);

            // }

            // 

            // // Update status menjadi cancelled daripada hapus permanent

            // $workshop->update(['status' => 'cancelled']);

            // 

            // // Kirim notifikasi ke peserta yang sudah terdaftar

            // $workshop->participants()->each(function ($participant) use ($workshop) {

            //     // Logic untuk mengirim email notifikasi pembatalan

            // });



            return redirect()->route('admin.workshop.index')->with('success', 'Workshop berhasil dibatalkan!');

            

        } catch (\Exception $e) {

            return redirect()->back()->withErrors(['error' => 'Terjadi kesalahan saat membatalkan workshop.']);

        }
    }



    public function search(Request $request)
    {
        $query = $request->get('q');
        
        // Logic pencarian workshop
        // $workshops = Workshop::where('title', 'like', "%{$query}%")
        //                    ->orWhere('location', 'like', "%{$query}%")
        //                    ->get();

        return response()->json([
            'status' => 'success',
            'data' => [] // hasil pencarian
        ]);
    }
}