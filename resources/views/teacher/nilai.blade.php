@extends('layout.main')

@section('head')
    <style>
        .container {
            margin-top: 40px;
        }

        .table-container {
            overflow-x: auto;
        }

        .table-container td {
            text-align: center;
        }
    </style>
@endsection

@section('content')
    <div class="flex space-x-4 mb-4">
        <div>
            <label for="mapel" class="block text-sm font-medium text-gray-700">Mapel</label>
            <select id="mapel" name="mapel"
                class="block w-40 h-10 pl-4 pr-10 text-sm border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Pilih Mapel</option>
                <option value="matematika">Matematika</option>
                <option value="bahasa-inggris">Bahasa Inggris</option>
                <option value="ipa">IPA</option>
            </select>
        </div>
        <div class="mt-5">
            <button id="addColumn"
                class="px-4 h-10 bg-green-800 text-white rounded-lg hover:bg-green-900 focus:outline-none">Add</button>
        </div>
    </div>

    <!-- Table -->
    <h1>{{ $title }}: {{ $subject->name }}</h1>

    <table>
        <thead>
            <tr>
                <th>Nama Siswa</th>
                @foreach ($grades->first() as $studentGrade)
                    <th>{{ $studentGrade->detailGrade->grade->nama }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($grades as $studentId => $studentGradeData)
                <tr>
                    <td>{{ $studentGradeData->first()->student->nama }}</td>
                    @foreach ($studentGradeData as $grade)
                        <td>{{ $grade->nilai }}</td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection

@section('script')
    <script>
        let columnCount = 1;

        function makeEditable(cell) {
            const currentValue = cell.innerText;
            const input = document.createElement('input');
            input.type = 'text';
            input.value = currentValue;
            input.className = "w-full border border-gray-300 p-2";
            cell.innerHTML = '';
            cell.appendChild(input);

            input.focus();
            input.addEventListener('blur', function() {
                cell.innerHTML = input.value;
            });

            input.addEventListener('keydown', function(event) {
                if (event.key === 'Enter') {
                    cell.innerHTML = input.value;
                }
            });
        }

        document.querySelectorAll('.editable').forEach(function(cell) {
            cell.addEventListener('click', function() {
                makeEditable(cell);
            });
        });

        document.getElementById('addColumn').addEventListener('click', function() {
            columnCount++;

            let headerRow = document.getElementById('tableHeader');
            let newHeader = document.createElement('th');
            newHeader.className = "py-3 px-6 text-center";
            newHeader.textContent = "TES " + columnCount;
            headerRow.appendChild(newHeader);

            let tableBody = document.getElementById('tableBody');
            let rows = tableBody.getElementsByTagName('tr');
            for (let i = 0; i < rows.length; i++) {
                let newCell = document.createElement('td');
                newCell.className = "py-3 px-6 text-center editable";
                newCell.textContent = 0;
                rows[i].appendChild(newCell);

                newCell.addEventListener('click', function() {
                    makeEditable(newCell);
                });
            }
        });

        document.getElementById('mapel').addEventListener('change', filterData);
        document.getElementById('kelas').addEventListener('change', filterData);

        function filterData() {
            const mapel = document.getElementById('mapel').value;
            const kelas = document.getElementById('kelas').value;
            const tableBody = document.getElementById('tableBody');
            const noDataMessage = document.getElementById('noDataMessage');

            if (mapel === 'matematika' && kelas === '7A') {
                tableBody.style.display = '';
                noDataMessage.classList.add('hidden');
            } else {
                tableBody.style.display = 'none';
                noDataMessage.classList.remove('hidden');
            }
        }
        filterData();
    </script>
@endsection
