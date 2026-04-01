@extends('layout.main')

@section('content')
    <div class="flex flex-col w-full py-8 rounded-lg shadow-xl items-center justify-center mb-10 px-10">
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

    {{-- Add new data --}}
    <button type="button" data-twe-ripple-init data-twe-ripple-color="light" id="btn-add" onclick="addData()"
        class="!fixed z-50 bottom-5 end-5 rounded-full bg-[#229656] p-4 text-sm font-medium uppercase leading-tight text-white shadow-white shadow-lg transition duration-300 ease-in-out hover:bg-[#229656b3] hover:shadow-white hover:shadow-xl focus:outline-none focus:ring-0 active:shadow-lg">
        <div class="flex gap-3 items-center justify-center">
            <svg class="w-5 h-5 fill-[#ffffff]" viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32V224H48c-17.7 0-32 14.3-32 32s14.3 32 32 32H192V432c0 17.7 14.3 32 32 32s32-14.3 32-32V288H400c17.7 0 32-14.3 32-32s-14.3-32-32-32H256V80z">
                </path>
            </svg>
            Tambah ekstrakurikuler baru
        </div>
    </button>
@endsection

@section('script')
    <script>
        function addData() {
            var body = `<div class="text-start">
            <label>Nama ekstrakurikuler</label>
            <input type="text" id="name" placeholder="Nama ekstrakurikuler"
                class="block min-h-[auto] w-full rounded bg-transparent border-[#d4d4d4] px-3 py-[0.32rem] mb-5 leading-[1.6] outline-none transition-all duration-200 ease-linear focus:placeholder:opacity-100 peer-focus:text-primary data-[twe-input-state-active]:placeholder:opacity-100 motion-reduce:transition-none"/>
            <label>Slug</label>
            <input type="text" id="slug" placeholder="Slug"
                class="block min-h-[auto] w-full rounded bg-transparent border-[#d4d4d4] px-3 py-[0.32rem] mb-5 leading-[1.6] outline-none transition-all duration-200 ease-linear focus:placeholder:opacity-100 peer-focus:text-primary data-[twe-input-state-active]:placeholder:opacity-100 motion-reduce:transition-none"/>
            <label>Guru pengajar</label>
            <select id="teacher-select" class="border-black">
            `;

            var teachers = @json($teachers);
            teachers.forEach(teacher => {
                body += `<option value="${teacher.id}">${teacher.nama}</option>`
            });
            body += `</select></div>`;

            Swal.fire({
                    title: '<div class="text-start">Membuat Ekstrakurikuler Baru</div>',
                    html: body,
                    showCancelButton: true,
                    confirmButtonText: 'Submit',
                    showLoaderOnConfirm: true,
                    didOpen: () => {
                        const select = document.getElementById('teacher-select');
                        const selectInstance = new te.Select(select, {
                            selectFilter: true
                        });

                        selectInstance.setValue(teachers)
                    },
                    preConfirm: async () => {
                        await fetch('{{ route('admin.extras.store') }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({
                                    name: document.getElementById('name').value,
                                    slug: document.getElementById('slug').value,
                                    teacher_id: document.getElementById('teacher-select').value,
                                })
                            })
                            .then(response => {
                                return response.json()
                                    .then(data => {
                                        if (!data.success) {
                                            return Swal.showValidationMessage(data.error_message);
                                        }
                                        return data;
                                    }).catch(error => {
                                        return Swal.showValidationMessage(error.message);
                                    })
                            });
                    }
                })
                .then(async (result) => {
                    if (result.isConfirmed) {
                        Swal.fire('Success !', 'Berhasil menambahkan ekstrakurikuler baru !',
                            'success').then((result) => location.reload());
                    }
                });
        }

        function edit(button) {
            var extra = extras.find((extra) => extra.id == button.value);
            var body = `<div class="text-start">
            <label>Nama ekstrakurikuler</label>
            <input type="text" id="nama" placeholder="Nama ekstrakurikuler" value="${extra.name}"
                class="block min-h-[auto] w-full rounded bg-transparent border-[#d4d4d4] px-3 py-[0.32rem] mb-5 leading-[1.6] outline-none transition-all duration-200 ease-linear focus:placeholder:opacity-100 peer-focus:text-primary data-[twe-input-state-active]:placeholder:opacity-100 motion-reduce:transition-none"/>
            <label>Slug</label>
            <input type="text" id="slug" placeholder="Slug" value="${extra.slug}"
                class="block min-h-[auto] w-full rounded bg-transparent border-[#d4d4d4] px-3 py-[0.32rem] mb-5 leading-[1.6] outline-none transition-all duration-200 ease-linear focus:placeholder:opacity-100 peer-focus:text-primary data-[twe-input-state-active]:placeholder:opacity-100 motion-reduce:transition-none"/>
            <label>Guru pengajar</label>
            <select id="teacher-select" class="border-black">
                <option value="${extra.teacher_id}">${extra.teacher.nama}</option>
            `;

            var teachers = @json($teachers);
            teachers.forEach(teacher => {
                if (teacher.id != extra.teacher_id)
                    body += `<option value="${teacher.id}">${teacher.nama}</option>`
            });
            body += `</select></div>`;


            Swal.fire({
                    title: '<div class="text-start"> Edit Ekstrakurikuler </div>',
                    html: body,
                    showCancelButton: true,
                    confirmButtonText: 'Update',
                    showLoaderOnConfirm: true,
                    didOpen: () => {
                        const select = document.getElementById('teacher-select');
                        const selectInstance = new te.Select(select, {
                            selectFilter: true
                        });

                        selectInstance.setValue(teachers)
                    },
                    preConfirm: async () => {
                        await fetch('{{ route('admin.extras.update', '') }}' +
                                `/${button.value}`, {
                                    method: 'PUT',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    },
                                    body: JSON.stringify({
                                        name: document.getElementById('nama').value,
                                        slug: document.getElementById('slug').value,
                                        teacher_id: document.getElementById('teacher-select').value,
                                    })
                                })
                            .then(response => {
                                return response.json()
                                    .then(data => {
                                        if (!data.success) {
                                            return Swal.showValidationMessage(data.error_message);
                                        }
                                        return data
                                    }).catch(error => {
                                        return Swal.showValidationMessage(error.message);
                                    })
                            });
                    }
                })
                .then(async (result) => {
                    if (result.isConfirmed) {
                        Swal.fire('Success !',
                            'Berhasil melakukan update ekstrakurikuler !',
                            'success').then((result) => location
                            .reload());
                    }
                });
        }

        function deleteAction(button) {
            var value = button.value;
            Swal.fire({
                icon: 'warning',
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    loader.style.zIndex = 10000;
                    loader.style.visibility = 'visible';

                    // parameter route pertama diisi route, kedua kosongi
                    const response = await fetch('{{ route('admin.extras.destroy', '') }}' +
                        `/${value}`, {
                            method: 'DELETE',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                        }).then(response => {
                        return response.json().then(data => {
                            loader.style.zIndex = -1;
                            loader.style.visibility = 'hidden';
                            if (!data.success) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error !',
                                    text: data.error_message
                                });
                            } else if (data.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Successfully deleted a !',
                                    showConfirmButton: false,
                                    timer: 1000
                                }).then((result) => {
                                    location.reload();
                                });
                            }
                        })
                    });
                }
            });
        }

        function redirectToStudents(id) {
            window.location = '{{ route('admin.evaluation.extra', '') }}' + `/${id}`;
        }
    </script>
    <script>
        const dataTable = document.getElementById('datatable');
        const extras = @json($extras);

        const column = [{
            label: "Nama ekstrakurikuler",
            field: "name",
            sort: true
        }, {
            label: "Slug",
            field: "slug",
            sort: true
        }, {
            label: "Guru Pengajar",
            field: "teacher",
            sort: true
        }, {
            label: "Data siswa",
            field: "students",
            sort: true
        }, {
            label: "Action",
            field: "action",
            sort: true
        }];

        var table = new te.Datatable(
            dataTable, {
                columns: column,
                rows: extras.map((item) => {
                    return {
                        ...item,
                        teacher: item.teacher.nama,
                        students: `<button type="button" onclick="redirectToStudents('${item.id}')"
                                    class="inline-block rounded bg-info px-6 pb-2 pt-2.5 text-xs font-medium uppercase leading-normal text-white shadow-info-3 transition duration-150 ease-in-out hover:bg-info hover:shadow-info-2 focus:bg-info focus:shadow-info-2 focus:outline-none focus:ring-0 active:bg-info active:shadow-info-2 dark:shadow-black/30 dark:hover:shadow-dark-strong dark:focus:shadow-dark-strong dark:active:shadow-dark-strong">
                                    Lihat data siswa
                                </button>`,
                        action: `
                        <button
                            id="edit-btn"
                            value=${item.id}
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
                        <button
                            value="${item.id}"
                            id="delete-btn"
                            type="button"
                            onclick="deleteAction(this)"
                            data-te-ripple-init
                            data-te-ripple-color="light"
                            data-te-toggle="tooltip"
                            title="Delete Group"
                            class="message-btn inline-block rounded-full bg-red-500 text-white p-1.5 mr-1 uppercase leading-normal shadow-[0_4px_9px_-4px_#3b71ca] transition duration-150 ease-in-out hover:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] focus:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] active:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] dark:shadow-[0_4px_9px_-4px_rgba(59,113,202,0.5)] dark:hover:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)] dark:focus:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)] dark:active:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)]">
                            <svg class="w-4 h-4 fill-[#ffffff]" viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">

                            <!--! Font Awesome Free 6.4.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2023 Fonticons, Inc. -->
                            <path d="M135.2 17.7C140.6 6.8 151.7 0 163.8 0H284.2c12.1 0 23.2 6.8 28.6 17.7L320 32h96c17.7 0 32 14.3 32 32s-14.3 32-32 32H32C14.3 96 0 81.7 0 64S14.3 32 32 32h96l7.2-14.3zM32 128H416V448c0 35.3-28.7 64-64 64H96c-35.3 0-64-28.7-64-64V128zm96 64c-8.8 0-16 7.2-16 16V432c0 8.8 7.2 16 16 16s16-7.2 16-16V208c0-8.8-7.2-16-16-16zm96 0c-8.8 0-16 7.2-16 16V432c0 8.8 7.2 16 16 16s16-7.2 16-16V208c0-8.8-7.2-16-16-16zm96 0c-8.8 0-16 7.2-16 16V432c0 8.8 7.2 16 16 16s16-7.2 16-16V208c0-8.8-7.2-16-16-16z"></path>

                            </svg>
                        </button>
                        `,
                    }
                })
            }, {
                hover: true,
                stripped: true
            },
        );

        document.getElementById('datatable-search-input').addEventListener('input', (e) => {
            table.search(e.target.value);
        });

        document.getElementById('period-select').addEventListener('change', async function() {
            table = new te.Datatable(dataTable, {
                column
            }, {
                loading: true
            });

            try {
                const response = await fetch('{{ route('admin.extras.data', '') }}' + `/${this.value}`, {
                    method: 'GET'
                });

                if (!response.ok) {
                    const errorData = await response.json();
                    throw new Error(errorData.message);
                }

                const data = await response.json();


                table.update({
                    columns: column,
                    rows: data.extras.map(item => {
                        return {
                            ...item,
                            teacher: item.teacher.nama,
                            students: `<button type="button" onclick="redirectToStudents('${item.id}')"
                                    class="inline-block rounded bg-info px-6 pb-2 pt-2.5 text-xs font-medium uppercase leading-normal text-white shadow-info-3 transition duration-150 ease-in-out hover:bg-info hover:shadow-info-2 focus:bg-info focus:shadow-info-2 focus:outline-none focus:ring-0 active:bg-info active:shadow-info-2 dark:shadow-black/30 dark:hover:shadow-dark-strong dark:focus:shadow-dark-strong dark:active:shadow-dark-strong">
                                    Lihat data siswa
                                </button>`,
                            action: `
                        <button
                            id="edit-btn"
                            value=${item.id}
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
                        <button
                            value="${item.id}"
                            id="delete-btn"
                            type="button"
                            onclick="deleteAction(this)"
                            data-te-ripple-init
                            data-te-ripple-color="light"
                            data-te-toggle="tooltip"
                            title="Delete Group"
                            class="message-btn inline-block rounded-full bg-red-500 text-white p-1.5 mr-1 uppercase leading-normal shadow-[0_4px_9px_-4px_#3b71ca] transition duration-150 ease-in-out hover:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] focus:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] active:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] dark:shadow-[0_4px_9px_-4px_rgba(59,113,202,0.5)] dark:hover:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)] dark:focus:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)] dark:active:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)]">
                            <svg class="w-4 h-4 fill-[#ffffff]" viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">

                            <!--! Font Awesome Free 6.4.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2023 Fonticons, Inc. -->
                            <path d="M135.2 17.7C140.6 6.8 151.7 0 163.8 0H284.2c12.1 0 23.2 6.8 28.6 17.7L320 32h96c17.7 0 32 14.3 32 32s-14.3 32-32 32H32C14.3 96 0 81.7 0 64S14.3 32 32 32h96l7.2-14.3zM32 128H416V448c0 35.3-28.7 64-64 64H96c-35.3 0-64-28.7-64-64V128zm96 64c-8.8 0-16 7.2-16 16V432c0 8.8 7.2 16 16 16s16-7.2 16-16V208c0-8.8-7.2-16-16-16zm96 0c-8.8 0-16 7.2-16 16V432c0 8.8 7.2 16 16 16s16-7.2 16-16V208c0-8.8-7.2-16-16-16zm96 0c-8.8 0-16 7.2-16 16V432c0 8.8 7.2 16 16 16s16-7.2 16-16V208c0-8.8-7.2-16-16-16z"></path>

                            </svg>
                        </button>
                        `
                        }
                    })
                }, {
                    loading: false
                });

                var period = $('#period-select').val();

                const isPeriodActive = $('#period-select').find(':selected').data('default') === 1;

                $('#edit-btn, #delete-btn').prop('disabled', !isPeriodActive);

                if (!isPeriodActive) {
                    $('#edit-btn, #delete-btn').addClass('disabled opacity-50 cursor-not-allowed');
                } else {
                    $('#edit-btn, #delete-btn').removeClass('disabled opacity-50 cursor-not-allowed');
                }
            } catch (error) {
                Swal.fire('Error', error.message, 'error')
            }
        });
    </script>
@endsection
