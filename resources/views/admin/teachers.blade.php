@extends('layout.main')

@section('head')
    <style>
        div:where(.swal2-container) .swal2-select {
            background-color: #fff !important;
            border: 1px solid #aaa !important;
            border-radius: 0.375rem !important;
            font-size: 1rem !important;
            color: #333 !important;
            height: 2.2rem !important;
            transition: border-color 0.2s ease-in-out, box-shadow 0.2s ease-in-out !important;
        }

        [type='text']:focus,
        input:where(:not([type])):focus,
        [type='email']:focus,
        [type='url']:focus,
        [type='password']:focus,
        [type='number']:focus,
        [type='date']:focus,
        [type='datetime-local']:focus,
        [type='month']:focus,
        [type='search']:focus,
        [type='tel']:focus,
        [type='time']:focus,
        [type='week']:focus,
        [multiple]:focus,
        textarea:focus,
        select:focus {
            --tw-ring-inset: transparent !important;
        }

        div:where(.swal2-container) .swal2-html-container {
            padding: 0 1rem !important;
            overflow: hidden;
        }
    </style>
@endsection

@section('content')
    @if (session()->has('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 2500
            });
        </script>
    @endif
    @if (session()->has('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: '{{ session('error') }}',
                showConfirmButton: false,
                timer: 2500
            });
        </script>
    @endif
    <div class="flex flex-col w-full pt-5 pb-16 rounded-lg shadow-xl items-center justify-center mb-10 px-10">
        <div class="flex flex-col md:flex-row gap-4">
            <button type="button"
                class="inline-block rounded bg-primary px-6 pb-2 pt-2.5 text-xs font-medium uppercase leading-normal text-white shadow-primary-3 transition duration-150 ease-in-out hover:bg-primary-accent-300 hover:shadow-primary-2 focus:bg-primary-accent-300 focus:shadow-primary-2 focus:outline-none focus:ring-0 active:bg-primary-600 active:shadow-primary-2 dark:shadow-black/30 dark:hover:shadow-dark-strong dark:focus:shadow-dark-strong dark:active:shadow-dark-strong"
                data-twe-toggle="modal" data-twe-target="#addModal" data-twe-ripple-init data-twe-ripple-color="light">
                Tambah guru baru
            </button>

            <button type="button"
                class="inline-block rounded bg-primary px-6 pb-2 pt-2.5 text-xs font-medium uppercase leading-normal text-white shadow-primary-3 transition duration-150 ease-in-out hover:bg-primary-accent-300 hover:shadow-primary-2 focus:bg-primary-accent-300 focus:shadow-primary-2 focus:outline-none focus:ring-0 active:bg-primary-600 active:shadow-primary-2 dark:shadow-black/30 dark:hover:shadow-dark-strong dark:focus:shadow-dark-strong dark:active:shadow-dark-strong"
                onclick="assign()">
                Assign guru ke mata pelajaran
            </button>
        </div>

        <div class="w-full relative my-8 mx-5" data-te-input-wrapper-init>
            <input type="search"
                class="peer block min-h-[auto] w-full rounded border-0 bg-transparent px-3 py-[0.32rem] leading-[1.6] outline-none transition-all duration-200 ease-linear focus:placeholder:opacity-100 peer-focus:text-primary data-[twe-input-state-active]:placeholder:opacity-100 motion-reduce:transition-none dark:text-white dark:placeholder:text-neutral-300 dark:peer-focus:text-primary [&:not([data-twe-input-placeholder-active])]:placeholder:opacity-0 dark:autofill:shadow-autofill"
                id="datatable-search-input" placeholder="Search" />
            <label for="datatable-search-input"
                class="pointer-events-none absolute left-3 top-0 mb-0 max-w-[90%] origin-[0_0] truncate pt-[0.37rem] leading-[1.6] text-neutral-500 transition-all duration-200 ease-out peer-focus:-translate-y-[0.9rem] peer-focus:scale-[0.8] peer-focus:text-primary peer-data-[twe-input-state-active]:-translate-y-[0.9rem] peer-data-[twe-input-state-active]:scale-[0.8] motion-reduce:transition-none dark:text-neutral-400 dark:peer-focus:text-primary">Search
            </label>
        </div>

        <div id="datatable" class="relative w-full py-5 z-[2]" data-te-fixed-header="true"></div>

        <button class="delete-subject-btn hidden"></button>
    </div>

    @include('partials.addTeacherModal')
    @include('partials.editTeacherModal')
@endsection

@section('script')
    <script>
        const dataTable = document.getElementById('datatable');
        const teachers = @json($teachers);
        let selectedTeacherIDs = [];

        var table = initTable(teachers)

        document.getElementById('datatable-search-input').addEventListener('input', (e) => {
            dataTable.replaceChildren();
            table = initTable(teachers.filter((teacher) => teacher.nama.toUpperCase().indexOf(e.target.value
                    .toUpperCase()) > -1 ||
                teacher.no_induk.toString().indexOf(e.target.value) > -1));
        });

        function initTable(data) {
            return new te.Datatable(
                dataTable, {
                    columns: [{
                            label: "No Induk",
                            field: "no_induk"
                        },
                        {
                            label: "Nama",
                            field: "nama"
                        },
                        {
                            label: "Pelajaran Yang Diajar",
                            field: "subjects"
                        },
                        {
                            label: "Action",
                            field: "action"
                        }
                    ],
                    rows: data.map((teacher) => {
                        return {
                            no_induk: teacher.no_induk,
                            nama: teacher.nama,
                            subjects: `<button type="button"
                                    onclick="showSubjects('${teacher.id}', '${teacher.nama}')"
                                    class="inline-block rounded bg-info px-6 pb-2 pt-2.5 text-xs font-medium uppercase leading-normal text-white shadow-info-3 transition duration-150 ease-in-out hover:bg-info hover:shadow-info-2 focus:bg-info focus:shadow-info-2 focus:outline-none focus:ring-0 active:bg-info active:shadow-info-2 dark:shadow-black/30 dark:hover:shadow-dark-strong dark:focus:shadow-dark-strong dark:active:shadow-dark-strong">
                                    Lihat mata pelajaran
                                </button>`,
                            action: `
                            <button
                            id="btn-edit"
                            value="${teacher.id}"
                            type="button"
                            onclick="openEditTeacherModal('${teacher.id}', '${teacher.nama}', '${teacher.no_induk}')"
                            data-twe-toggle="modal" data-twe-target="#editModal"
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
                            value="${teacher.id}"
                            id="btn-delete"
                            type="button"
                            onclick="deleteTeacher('${teacher.id}')"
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
                        };
                    })
                }, {
                    hover: true,
                    stripped: true,
                    multi: true,
                    selectable: true
                }
            );

            return table;
        }

        function getIdByNoInduk(no_induk) {
            const teacher = teachers.find(t => t.no_induk.toString() === no_induk.toString());
            return teacher ? teacher.id : null;
        }

        dataTable.addEventListener('selectRows.te.datatable', (e) => {
            selectedTeacherIDs = e.selectedRows.map(row => {
                const no_induk = row.no_induk;
                const id = getIdByNoInduk(no_induk);
                return id;
            });
        });


        document.getElementById('datatable-search-input').addEventListener('input', (e) => {
            const filteredTeachers = teachers.filter((teacher) => teacher.nama.toUpperCase().indexOf(e.target
                    .value.toUpperCase()) > -1 ||
                teacher.no_induk.toString().indexOf(e.target.value) > -1);

            dataTable.replaceChildren();
            initTable(filteredTeachers);
        });
    </script>
    <script>
        function openEditTeacherModal(id, nama, no_induk) {
            document.getElementById('editNama').value = nama;
            document.getElementById('editNoInduk').value = no_induk;
            document.getElementById('editID').value = id;
        }

        function updateTeacher() {
            const id = document.getElementById('editID').value;
            const nama = document.getElementById('editNama').value;
            const no_induk = document.getElementById('editNoInduk').value;

            $.ajax({
                url: `/admin/teachers/${id}`,
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    nama,
                    no_induk
                },
                success: function(response) {
                    if (response.success) {
                        document.querySelector('.closeModal').click();
                        Swal.fire({
                            icon: 'success',
                            title: response.success,
                            showConfirmButton: false,
                            timer: 2500
                        }).then(() => {
                            const teacherIndex = teachers.findIndex(teacher => teacher.id == id);
                            if (teacherIndex !== -1) {
                                teachers[teacherIndex].nama = nama;
                                teachers[teacherIndex].no_induk = no_induk;
                            }

                            dataTable.replaceChildren();
                            initTable(teachers);
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: response.error,
                            showConfirmButton: false,
                            timer: 2500
                        });
                    }
                },
                error: function(error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Something went wrong!',
                        showConfirmButton: false,
                        timer: 2500
                    });
                }
            });
        }

        function deleteTeacher(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/admin/teachers/${id}`,
                        method: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: response.success,
                                    showConfirmButton: false,
                                    timer: 2500
                                }).then(() => {
                                    const updatedTeachers = teachers.filter(teacher => teacher
                                        .id != id);
                                    dataTable.replaceChildren();
                                    initTable(updatedTeachers);
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: response.error,
                                    showConfirmButton: false,
                                    timer: 2500
                                });
                            }
                        },
                        error: function(error) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Something went wrong!',
                                showConfirmButton: false,
                                timer: 2500
                            });
                        }
                    });
                }
            });
        }

        function assign() {
            if (selectedTeacherIDs.length === 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'Please select at least one teacher',
                    showConfirmButton: false,
                    timer: 2500
                });
                return;
            }

            const subjects = @json($subjects);
            const inputOptions = {};
            subjects.forEach(subject => {
                inputOptions[subject.id] = subject.name;
            });

            Swal.fire({
                title: 'Assign Teachers to Subject',
                input: 'select',
                inputOptions: inputOptions,
                inputPlaceholder: 'Select a subject',
                showCancelButton: true,
                confirmButtonText: 'Assign',
                showLoaderOnConfirm: true,
                preConfirm: (subjectID) => {
                    return $.ajax({
                        url: '/admin/assignTeacherstoSubject',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            teacherIDs: selectedTeacherIDs,
                            subjectID
                        }
                    });
                },
                allowOutsideClick: () => !Swal.isLoading()
            }).then((result) => {
                if (result.isConfirmed) {
                    if (result.value.success) {
                        Swal.fire({
                            icon: 'success',
                            title: result.value.success,
                            showConfirmButton: false,
                            timer: 2500
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: result.value.error,
                            showConfirmButton: false,
                            timer: 2500
                        });
                    }
                }
            });
        }


        function showSubjects(id, nama) {
            Swal.fire({
                title: "Fetching data...",
                allowOutSideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            $.ajax({
                url: `/admin/teachers/${id}/subjects`,
                method: 'GET',
                success: function(response) {
                    Swal.close();
                    if (response.success) {
                        Swal.fire({
                            title: `${nama}`,
                            html: response.success,
                            showConfirmButton: false,
                            showCloseButton: true
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: response.error,
                            showConfirmButton: false,
                            timer: 2500
                        });
                    }
                },
                error: function(error) {
                    Swal.close();
                    Swal.fire({
                        icon: 'error',
                        title: 'Something went wrong!',
                        showConfirmButton: false,
                        timer: 2500
                    });
                }
            });
        }
    </script>
    <script>
        $(document).ready(function() {
            $(document).on('click', '.delete-subject-btn', function() {
                const subject = $(this).data('id');
                deleteSubject(subject);
            });
        });

        function deleteSubject(subject) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/admin/teachers/deleteSubject/${subject}`,
                        method: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: response.success,
                                    showConfirmButton: false,
                                    timer: 2500
                                }).then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: response.error,
                                    showConfirmButton: false,
                                    timer: 2500
                                });
                            }
                        },
                        error: function(error) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Something went wrong!',
                                showConfirmButton: false,
                                timer: 2500
                            });
                        }
                    });
                }
            });
        }
    </script>
@endsection
