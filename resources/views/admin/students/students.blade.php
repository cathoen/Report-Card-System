@extends('layout.main')

@section('content')
    @if (session()->has('success'))
        <script>
            Swal.fire('Success', '{{ session('success') }}', 'success');
        </script>
    @endif
    @if (session()->has('error'))
        <script>
            Swal.fire('Error', '{{ session('error') }}', 'error');
        </script>
    @endif
    <div class="flex flex-col w-full py-8 rounded-lg shadow-xl items-center justify-center mb-10 px-10">
        <div class="flex justify-start flex-col mb-5">
            <h1 class="text-xl text-start font-bold">Input excel siswa</h1>
            <form action="{{ route('admin.students.store') }}" enctype="multipart/form-data" method="POST"
                class="grid md:grid-cols-2">
                @csrf
                <input name="file"
                    class="relative m-0 block w-full min-w-0 flex-auto cursor-pointer rounded border border-solid border-secondary-500 bg-transparent bg-clip-padding px-3 py-[0.32rem] text-base font-normal text-surface transition duration-300 ease-in-out file:-mx-3 file:-my-[0.32rem] file:me-3 file:cursor-pointer file:overflow-hidden file:rounded-none file:border-0 file:border-e file:border-solid file:border-inherit file:bg-transparent file:px-3  file:py-[0.32rem] file:text-surface focus:border-primary focus:text-gray-700 focus:shadow-inset focus:outline-none dark:border-white/70 dark:text-white  file:dark:text-white"
                    type="file" id="formFile" />
                <button type="submit"
                    class="inline-block rounded bg-success px-6 pb-2 pt-2.5 text-xs font-medium uppercase leading-normal text-white shadow-success-3 transition duration-150 ease-in-out hover:bg-success-accent-300 hover:shadow-success-2 focus:bg-success-accent-300 focus:shadow-success-2 focus:outline-none focus:ring-0 active:bg-success-600 active:shadow-success-2 motion-reduce:transition-none">
                    Upload
                </button>
            </form>
        </div>

        <div class="w-full grid md:grid-cols-2 gap-5 mb-5">
            <div class="w-full">
                <select id="kelas-select" name="kelas" data-te-select-init onchange="kelasChange(this)">
                    <option value="all">Semua</option>
                    @foreach ($kelas as $k)
                        <option value="{{ $k->id }}">{{ $k->kelas }}-{{ $k->paralel }}</option>
                    @endforeach
                </select>
                <label for="kelas-select" data-te-select-label-ref>Pilih kelas</label>
            </div>
            <div class="w-full">
                <select id="extra-select" name="extra" data-te-select-init onchange="extraChange(this)">
                    <option value="all">Semua</option>

                    @foreach ($extras as $extra)
                        <option value="{{ $extra->id }}">{{ $extra->name }}</option>
                    @endforeach

                </select>
                <label for="extra-select" data-te-select-label-ref>Pilih extra</label>
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-5 mb-5">
            <button type="button" onclick="window.location = '{{ route('admin.students.view.class') }}'"
                class="inline-block rounded bg-primary px-6 pb-2 pt-2.5 text-xs font-medium uppercase leading-normal text-white shadow-primary-3 transition duration-150 ease-in-out hover:bg-primary-accent-300 hover:shadow-primary-2 focus:bg-primary-accent-300 focus:shadow-primary-2 focus:outline-none focus:ring-0 active:bg-primary-600 active:shadow-primary-2 motion-reduce:transition-none">
                Assign siswa ke kelas
            </button>
            <button type="button" onclick="window.location = '{{ route('admin.students.view.extra') }}'"
                class="inline-block rounded bg-info px-6 pb-2 pt-2.5 text-xs font-medium uppercase leading-normal text-white shadow-info-3 transition duration-150 ease-in-out hover:bg-info-accent-300 hover:shadow-info-2 focus:bg-info-accent-300 focus:shadow-info-2 focus:outline-none focus:ring-0 active:bg-info-600 active:shadow-info-2 motion-reduce:transition-none">
                Assign siswa ke ekstrakurikuler
            </button>
        </div>

        <div class="w-full relative mb-3 mx-5" data-te-input-wrapper-init>
            <input type="search"
                class="peer block min-h-[auto] w-full rounded border-0 bg-transparent px-3 py-[0.32rem] leading-[1.6] outline-none transition-all duration-200 ease-linear focus:placeholder:opacity-100 peer-focus:text-primary data-[twe-input-state-active]:placeholder:opacity-100 motion-reduce:transition-none dark:text-white dark:placeholder:text-neutral-300 dark:peer-focus:text-primary [&:not([data-twe-input-placeholder-active])]:placeholder:opacity-0 dark:autofill:shadow-autofill"
                id="datatable-search-input" placeholder="Search" />
            <label for="datatable-search-input"
                class="pointer-events-none absolute left-3 top-0 mb-0 max-w-[90%] origin-[0_0] truncate pt-[0.37rem] leading-[1.6] text-neutral-500 transition-all duration-200 ease-out peer-focus:-translate-y-[0.9rem] peer-focus:scale-[0.8] peer-focus:text-primary peer-data-[twe-input-state-active]:-translate-y-[0.9rem] peer-data-[twe-input-state-active]:scale-[0.8] motion-reduce:transition-none dark:text-neutral-400 dark:peer-focus:text-primary">Search
            </label>
        </div>

        <div id="datatable" class="relative w-full py-5 z-[2]" data-te-fixed-header="true"></div>

    </div>


    <button type="button" data-twe-ripple-init data-twe-ripple-color="light" id="btn-add"
        onclick="window.location = '{{ route('admin.students.excel') }}'"
        class="!fixed z-50 bottom-5 end-5 rounded-full bg-[#229656] p-4 text-sm font-medium uppercase leading-tight text-white shadow-white shadow-lg transition duration-300 ease-in-out hover:bg-[#229656b3] hover:shadow-white hover:shadow-xl focus:outline-none focus:ring-0 active:shadow-lg">
        <div class="flex gap-3 items-center justify-center">
            <svg class="w-5 h-5 fill-[#ffffff]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                <path
                    d="M48 448L48 64c0-8.8 7.2-16 16-16l160 0 0 80c0 17.7 14.3 32 32 32l80 0 0 288c0 8.8-7.2 16-16 16L64 464c-8.8 0-16-7.2-16-16zM64 0C28.7 0 0 28.7 0 64L0 448c0 35.3 28.7 64 64 64l256 0c35.3 0 64-28.7 64-64l0-293.5c0-17-6.7-33.3-18.7-45.3L274.7 18.7C262.7 6.7 246.5 0 229.5 0L64 0zm90.9 233.3c-8.1-10.5-23.2-12.3-33.7-4.2s-12.3 23.2-4.2 33.7L161.6 320l-44.5 57.3c-8.1 10.5-6.3 25.5 4.2 33.7s25.5 6.3 33.7-4.2L192 359.1l37.1 47.6c8.1 10.5 23.2 12.3 33.7 4.2s12.3-23.2 4.2-33.7L222.4 320l44.5-57.3c8.1-10.5 6.3-25.5-4.2-33.7s-25.5-6.3-33.7 4.2L192 280.9l-37.1-47.6z" />
            </svg>
            Template Excel Siswa
        </div>
    </button>
@endsection

@section('script')
    <script src="{{ asset('js/swal.js') }}"></script>
    <script>
        function kelasChange(element) {
            dataKelas = element.value;

            dataTable.replaceChildren();
            tableChange();

        }

        function extraChange(element) {
            extra = element.value;

            dataTable.replaceChildren();
            tableChange();
        }

        function tableChange() {
            var data = students;
            if (dataKelas && extra) {
                if (dataKelas == 'all' && extra == 'all') {
                    data = students;
                } else if (dataKelas == 'all') {
                    data = students.filter((student) => student.extracurriculars.some((extracurricular) =>
                        extracurricular.id == extra));
                } else if (extra == 'all') {
                    data = students.filter((student) => student.kelas_id == dataKelas);
                } else {
                    data = students.filter((student) => student.kelas_id == dataKelas);
                    data = data.filter((student) => student.extracurriculars.some((extracurricular) =>
                        extracurricular.id == extra));
                }
            } else if (dataKelas) {
                if (dataKelas != 'all')
                    data = students.filter((student) => student.kelas_id == dataKelas);
            } else if (extra) {
                if (extra != 'all')
                    data = students.filter((student) => student.extracurriculars.some((extracurricular) =>
                        extracurricular.id == extra));
            }
            table = initTable(data);
        }

        function edit(button) {
            var student = students.find((student) => student.id == button.value);

            var body = `<div class="text-start">
            <label>Nomor Induk</label>
            <input type="text" id="no_induk" placeholder="Nomor induk" value="${student.no_induk}"
                class="block min-h-[auto] w-full rounded border-1 border-black bg-transparent px-3 py-[0.32rem] mb-5 leading-[1.6] outline-none transition-all duration-200 ease-linear focus:placeholder:opacity-100 peer-focus:text-primary data-[twe-input-state-active]:placeholder:opacity-100 motion-reduce:transition-none"/>
            <label>Nama</label>
            <input type="text" id="nama" placeholder="nama" value="${student.nama}"
                class="block min-h-[auto] w-full rounded border-1 border-black bg-transparent px-3 py-[0.32rem] mb-5 leading-[1.6] outline-none transition-all duration-200 ease-linear focus:placeholder:opacity-100 peer-focus:text-primary data-[twe-input-state-active]:placeholder:opacity-100 motion-reduce:transition-none"/>
            <label>Kelas</label>
            `;

            if (student.kelas_id) {
                body += `<select name="kelas" id="kelas"
                    class="w-full bg-transparent text-gray-900 border-1 rounded-md p-2 mb-5 focus:bg-gray-200 focus:outline-none focus:ring-1 focus:ring-blue-500 transition ease-in-out duration-150">
                <option value="${student.kelas_id}">${student.kelas.kelas}-${student.kelas.paralel}</option>
                `;
                kelas.forEach(k => {
                    if (k.id != student.kelas_id)
                        body += `<option value='${k.id}'>${k.kelas}-${k.paralel}</option>`
                });
            } else {
                body += `<select name="kelas" id="kelas"
                    class="w-full bg-transparent text-gray-900 border-1 rounded-md p-2 mb-5 focus:bg-gray-200 focus:outline-none focus:ring-1 focus:ring-blue-500 transition ease-in-out duration-150">
                    `;
                kelas.forEach(k => {
                    body += `<option value='${k.id}'>${k.kelas}-${k.paralel}</option>`
                });
            }

            body += `</select>
            <h1 class="mb-3">Ekstrakuriruler</h1>`;

            for (const extra of extracurriculars) {
                if (student.extracurriculars) {
                    if (student.extracurriculars.find(item => item.id == extra.id)) {
                        body += `<div class="mb-[0.125rem] block min-h-[1.5rem] ps-[1.5rem]">
                        <input type="checkbox" value="${extra.id}" name="extra" checked
                            class="relative float-left -ms-[1.5rem] me-[6px] mt-[0.15rem] h-[1.125rem] w-[1.125rem] appearance-none rounded-[0.25rem] border-[0.125rem] border-solid border-secondary-500 outline-none before:pointer-events-none before:absolute before:h-[0.875rem] before:w-[0.875rem] before:scale-0 before:rounded-full before:bg-transparent before:opacity-0 before:shadow-checkbox before:shadow-transparent before:content-[''] checked:border-primary checked:bg-primary checked:before:opacity-[0.16] checked:after:absolute checked:after:-mt-px checked:after:ms-[0.25rem] checked:after:block checked:after:h-[0.8125rem] checked:after:w-[0.375rem] checked:after:rotate-45 checked:after:border-[0.125rem] checked:after:border-l-0 checked:after:border-t-0 checked:after:border-solid checked:after:border-white checked:after:bg-transparent checked:after:content-[''] hover:cursor-pointer hover:before:opacity-[0.04] hover:before:shadow-black/60 focus:shadow-none focus:transition-[border-color_0.2s] focus:before:scale-100 focus:before:opacity-[0.12] focus:before:shadow-black/60 focus:before:transition-[box-shadow_0.2s,transform_0.2s] focus:after:absolute focus:after:z-[1] focus:after:block focus:after:h-[0.875rem] focus:after:w-[0.875rem] focus:after:rounded-[0.125rem] focus:after:content-[''] checked:focus:before:scale-100 checked:focus:before:shadow-checkbox checked:focus:before:transition-[box-shadow_0.2s,transform_0.2s] checked:focus:after:-mt-px checked:focus:after:ms-[0.25rem] checked:focus:after:h-[0.8125rem] checked:focus:after:w-[0.375rem] checked:focus:after:rotate-45 checked:focus:after:rounded-none checked:focus:after:border-[0.125rem] checked:focus:after:border-l-0 checked:focus:after:border-t-0 checked:focus:after:border-solid checked:focus:after:border-white checked:focus:after:bg-transparent rtl:float-right dark:border-neutral-400 dark:checked:border-primary dark:checked:bg-primary" 
                            />
                        <label
                            class="inline-block ps-[0.15rem] hover:cursor-pointer"
                            for="extra">
                            ${extra.name}
                        </label>
                    </div>`;
                        continue;
                    }
                }
                body += `<div class="mb-[0.125rem] block min-h-[1.5rem] ps-[1.5rem]">
                        <input type="checkbox" value="${extra.id}" name="extra"
                            class="relative float-left -ms-[1.5rem] me-[6px] mt-[0.15rem] h-[1.125rem] w-[1.125rem] appearance-none rounded-[0.25rem] border-[0.125rem] border-solid border-secondary-500 outline-none before:pointer-events-none before:absolute before:h-[0.875rem] before:w-[0.875rem] before:scale-0 before:rounded-full before:bg-transparent before:opacity-0 before:shadow-checkbox before:shadow-transparent before:content-[''] checked:border-primary checked:bg-primary checked:before:opacity-[0.16] checked:after:absolute checked:after:-mt-px checked:after:ms-[0.25rem] checked:after:block checked:after:h-[0.8125rem] checked:after:w-[0.375rem] checked:after:rotate-45 checked:after:border-[0.125rem] checked:after:border-l-0 checked:after:border-t-0 checked:after:border-solid checked:after:border-white checked:after:bg-transparent checked:after:content-[''] hover:cursor-pointer hover:before:opacity-[0.04] hover:before:shadow-black/60 focus:shadow-none focus:transition-[border-color_0.2s] focus:before:scale-100 focus:before:opacity-[0.12] focus:before:shadow-black/60 focus:before:transition-[box-shadow_0.2s,transform_0.2s] focus:after:absolute focus:after:z-[1] focus:after:block focus:after:h-[0.875rem] focus:after:w-[0.875rem] focus:after:rounded-[0.125rem] focus:after:content-[''] checked:focus:before:scale-100 checked:focus:before:shadow-checkbox checked:focus:before:transition-[box-shadow_0.2s,transform_0.2s] checked:focus:after:-mt-px checked:focus:after:ms-[0.25rem] checked:focus:after:h-[0.8125rem] checked:focus:after:w-[0.375rem] checked:focus:after:rotate-45 checked:focus:after:rounded-none checked:focus:after:border-[0.125rem] checked:focus:after:border-l-0 checked:focus:after:border-t-0 checked:focus:after:border-solid checked:focus:after:border-white checked:focus:after:bg-transparent rtl:float-right dark:border-neutral-400 dark:checked:border-primary dark:checked:bg-primary" 
                            />
                        <label
                            class="inline-block ps-[0.15rem] hover:cursor-pointer"
                            for="extra">
                            ${extra.name}
                        </label>
                    </div>`;
            }

            body += `</div>`;

            Swal.fire({
                    title: '<div class="text-start"> Edit data siswa </div>',
                    html: body,
                    showCancelButton: true,
                    confirmButtonText: 'Update'
                })
                .then(async (result) => {
                    if (result.isConfirmed) {
                        var data_extra = [];
                        document.querySelectorAll('input[name="extra"]:checked').forEach(extra => {
                            data_extra.push(extra.value);
                        });
                        await fetch('{{ route('admin.students.update', '') }}' +
                                `/${button.value}`, {
                                    method: 'PUT',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    },
                                    body: JSON.stringify({
                                        no_induk: document.getElementById('no_induk').value,
                                        nama: document.getElementById('nama').value,
                                        kelas: document.getElementById('kelas').value,
                                        extra: data_extra,
                                    })
                                })
                            .then(response => {
                                return response.json()
                                    .then(data => {
                                        if (!data.success) {
                                            errorSwal(data.error_message);
                                        } else {
                                            successSwal(data.message);
                                        }
                                    })
                            });
                    }
                });
        }

        function initTable(data) {
            return new te.Datatable(
                dataTable, {
                    columns: column,
                    rows: data.map((item) => {
                        return {
                            ...item,
                            kelas: item.kelas ? item.kelas.kelas + '-' + item.kelas.paralel : '-',
                            extra: item.extracurriculars ? item.extracurriculars.map(extra => extra.name)
                                .join(
                                    ', ') : 'unasigned',
                            action: getActionButtons(item.id),
                        }
                    })
                }, {
                    hover: true,
                    stripped: true
                },
            );
        }

        function getActionButtons(data) {
            return `
                        <button
                            id="edit-btn"
                            value=${data}
                            type="button"
                            onclick="edit(this)"
                            data-te-ripple-init
                            data-te-ripple-color="light"
                            data-te-toggle="modal"
                            data-te-target="#editModal"
                            class="message-btn inline-block rounded-full bg-[#f59e0b] text-white p-1.5 mr-1 uppercase leading-normal shadow-[0_4px_9px_-4px_#3b71ca] transition duration-150 ease-in-out hover:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] focus:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] active:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] dark:shadow-[0_4px_9px_-4px_rgba(59,113,202,0.5)] dark:hover:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)] dark:focus:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)] dark:active:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)]">
                            <svg class="w-4 h-4 fill-[#ffffff]" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">

                            <!--! Font Awesome Free 6.4.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2023 Fonticons, Inc. -->
                            <path d="M410.3 231l11.3-11.3-33.9-33.9-62.1-62.1L291.7 89.8l-11.3 11.3-22.6 22.6L58.6 322.9c-10.4 10.4-18 23.3-22.2 37.4L1 480.7c-2.5 8.4-.2 17.5 6.1 23.7s15.3 8.5 23.7 6.1l120.3-35.4c14.1-4.2 27-11.8 37.4-22.2L387.7 253.7 410.3 231zM160 399.4l-9.1 22.7c-4 3.1-8.5 5.4-13.3 6.9L59.4 452l23-78.1c1.4-4.9 3.8-9.4 6.9-13.3l22.7-9.1v32c0 8.8 7.2 16 16 16h32zM362.7 18.7L348.3 33.2 325.7 55.8 314.3 67.1l33.9 33.9 62.1 62.1 33.9 33.9 11.3-11.3 22.6-22.6 14.5-14.5c25-25 25-65.5 0-90.5L453.3 18.7c-25-25-65.5-25-90.5 0zm-47.4 168l-144 144c-6.2 6.2-16.4 6.2-22.6 0s-6.2-16.4 0-22.6l144-144c6.2-6.2 16.4-6.2 22.6 0s6.2 16.4 0 22.6z"></path>

                            </svg>
                        </button>
                        `
        }
    </script>
    <script>
        const dataTable = document.getElementById('datatable');
        var students = @json($students);
        const kelas = @json($kelas);
        const extracurriculars = @json($extras);
        var dataKelas, extra;
        var period = @json($period);

        var column = [{
                label: "No induk",
                field: "no_induk",
            }, {
                label: "Nama",
                field: "nama",
            },
            {
                label: "Kelas",
                field: "kelas",
            },
            {
                label: "Ekstrakurikuler",
                field: "extra",
            },
            {
                label: "Action",
                field: "action",
            }
        ];

        var selected = [];

        var table;
        table = initTable(students.filter(student => student.kelas.period_id == period.id));


        document.getElementById('datatable-search-input').addEventListener('input', (e) => {
            dataTable.replaceChildren();
            table = initTable(students.filter((student) => student.nama.toUpperCase().indexOf(e.target.value
                    .toUpperCase()) > -1 ||
                student.no_induk.toString().indexOf(e.target.value) > -1));
        });

        document.querySelector('form').addEventListener('submit', function() {
            Swal.fire({
                title: "Retrieving data...",
                allowOutSideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
        });

        document.getElementById('period-select').addEventListener('change', async function() {
            table = new te.Datatable(dataTable, {
                column
            }, {
                loading: true
            });

            try {
                var response = await fetch('{{ route('admin.students.data', '') }}' + '/' + this.value, {
                    method: 'GET'
                });

                if (!response.ok) {
                    dataTable.replaceChildren();
                    table = initTable(students);
                    
                    const errorData = await response.json();
                    throw new Error(errorData.message);
                }

                var data = await response.json();
                data = data.data;
                column = data['columns'];
                table.update({
                    columns: column,
                    rows: data['students']
                }, {
                    loading: false
                });

                let kelasSelect = document.getElementById('kelas-select');
                let extraSelect = document.getElementById('extra-select');
                kelasSelect.innerHTML = '';
                extraSelect.innerHTML = '';

                kelasSelect.insertAdjacentHTML('beforeend', '<option value="all">Semua</option>')
                data['kelas'].forEach(kelas => {
                    kelasSelect.insertAdjacentHTML('beforeend',
                        `<option value="${kelas.id}">${kelas.kelas}-${kelas.paralel}</option>`);
                });

                extraSelect.insertAdjacentHTML('beforeend', '<option value="all">Semua</option>')
                data['extra'].forEach(extra => {
                    extraSelect.insertAdjacentHTML('beforeend',
                        `<option value="${extra.id}">${extra.name}</option>`);
                });

            } catch (error) {
                Swal.fire('Error', 'Unexpected error', 'error');

                dataTable.replaceChildren();
            }
        });
    </script>
@endsection
