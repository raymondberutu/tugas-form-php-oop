<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Membuat Form Sederhana (Simulasi)</title>
    <!-- Menggunakan Tailwind CSS untuk styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Styling agar persis seperti gambar referensi */
        input, textarea {
            border: 1px solid #e5e7eb;
            border-radius: 4px;
            padding: 8px 12px;
            width: 100%;
            margin-bottom: 12px;
            font-size: 13px;
            color: #374151;
        }
        input::placeholder, textarea::placeholder {
            color: #9ca3af;
        }
        input:focus, textarea:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 1px #3b82f6;
        }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen font-sans">

    <!-- Container Form -->
    <div class="bg-white p-10 rounded-lg shadow-sm w-full max-w-[500px] border border-gray-200">
        
        <!-- Tampilan Form Sederhana -->
        <form id="userForm">
            <div>
                <input type="text" name="firstname" placeholder="Firstname" required>
            </div>
            <div>
                <input type="text" name="lastname" placeholder="Lastname" required>
            </div>
            <div>
                <input type="tel" name="phonenumber" placeholder="Phone Number" required>
            </div>
            <div>
                <textarea name="address" placeholder="Address" rows="4" required></textarea>
            </div>
            <div class="text-center mt-2">
                <button type="submit" class="bg-[#4b94f1] hover:bg-blue-500 text-white py-1.5 px-8 rounded-full text-xs transition duration-200 shadow-sm">
                    Submit
                </button>
            </div>
        </form>

        <!-- Tempat untuk menampilkan Hasil Inputan -->
        <div id="resultContainer"></div>
    </div>

    <script>
        // 1. Membuat Class JavaScript untuk mensimulasikan OOP PHP
        class UserProfile {
            constructor(firstName, lastName, phoneNumber, address) {
                // Mencegah XSS sederhana dengan mengganti karakter HTML
                this.firstName = this.escapeHtml(firstName);
                this.lastName = this.escapeHtml(lastName);
                this.phoneNumber = this.escapeHtml(phoneNumber);
                this.address = this.escapeHtml(address);
            }

            // Helper method untuk escape HTML (mirip htmlspecialchars di PHP)
            escapeHtml(text) {
                const div = document.createElement('div');
                div.innerText = text;
                return div.innerHTML;
            }

            // Method untuk menampilkan hasil sesuai format yang diminta
            displayResult() {
                return `
                    <div class='mt-8 pt-6 border-t border-gray-100 text-left text-sm text-gray-800'>
                        <p class='mb-1 font-semibold'>Hi, my name is ${this.firstName} ${this.lastName}</p>
                        <p class='mb-1 font-semibold'>Phone Number : <span class='font-normal'>${this.phoneNumber}</span></p>
                        <p class='mb-1 font-semibold'>Address : <span class='font-normal'>${this.address}</span></p>
                        <button type="button" onclick="resetForm()" class='text-[10px] text-gray-400 mt-4 inline-block hover:text-gray-600'>Reset</button>
                    </div>
                `;
            }
        }

        // 2. Logika untuk memproses inputan ketika disubmit
        const form = document.getElementById('userForm');
        const resultContainer = document.getElementById('resultContainer');

        form.addEventListener('submit', function(event) {
            // Mencegah halaman reload (karena kita simulasi di frontend)
            event.preventDefault();

            // Mengambil data dari form
            const formData = new FormData(form);
            
            // Membuat Object baru dari class UserProfile
            const user = new UserProfile(
                formData.get('firstname'),
                formData.get('lastname'),
                formData.get('phonenumber'),
                formData.get('address')
            );

            // Menampilkan hasilnya ke dalam container
            resultContainer.innerHTML = user.displayResult();
        });

        // Fungsi untuk tombol reset form
        function resetForm() {
            form.reset();
            resultContainer.innerHTML = '';
        }
    </script>
</body>
</html>