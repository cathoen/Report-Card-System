@extends('layout.main')

@section('content')
    @if (session()->has('error'))
        <script>
            Swal.fire('Error', '{{ session('error') }}', 'error');
        </script>
    @endif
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
@endsection

@section('script')
    <script src="{{ asset('js/swal.js') }}"></script>
    <script>
        document.getElementById('datatable-search-input').addEventListener('input', (e) => {
            dataTable.replaceChildren();
            table = initTable(students.filter((student) => student.nama.toUpperCase().indexOf(e.target.value
                    .toUpperCase()) > -1 ||
                student.no_induk.toString().indexOf(e.target.value) > -1));
        });
    </script>
    <script>
        async function edit(button) {
            const kelas = @json($classes);
            const selectedKelasId = kelas[0].id;
            const student = students.find((student) => student.id == button.value);
            const studentClass = classes.find((classItem) => classItem.id === student.kelas_id);
            const kelasParalel = studentClass ? `${studentClass.kelas}-${studentClass.paralel}` : 'No class assigned';

            const body = `
                <div class="text-start">
                    <label>Nomor Induk: ${student.no_induk}</label>
                    <br><br>
                    <label>Nama: ${student.nama}</label>
                    <br><br>
                    <label>Kelas: ${kelasParalel}</label>
                    <br><br>
                    <label for="sakit">Sakit</label><br>
                    <input type="number" id="sakit" name="sakit" placeholder="Sakit" class="form-control" min="0" value="${student.sakit || 0}" />
                    <br><br>
                    <label for="izin">Izin</label><br>
                    <input type="number" id="izin" name="izin" placeholder="Izin" class="form-control" min="0" value="${student.izin || 0}" />
                    <br><br>
                    <label for="alpha">Alpha</label><br>
                    <input type="number" id="alpha" name="alpha" placeholder="Alpha" class="form-control" min="0" value="${student.alpha || 0}" />
                </div>`;

            Swal.fire({
                    title: '<div class="text-start">Edit data kehadiran siswa</div>',
                    html: body,
                    showCancelButton: true,
                    confirmButtonText: 'Update'
                })
                .then(async (result) => {
                    if (result.isConfirmed) {
                        const sakit = document.getElementById('sakit').value;
                        const izin = document.getElementById('izin').value;
                        const alpha = document.getElementById('alpha').value;

                        await fetch('{{ route('teacher.wali.updateHadir', '') }}' + `/${button.value}`, {
                                method: 'PUT',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({
                                    siswa_id: student.id,
                                    kelas_id: selectedKelasId,
                                    sakit: sakit,
                                    izin: izin,
                                    alpha: alpha,
                                })
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (!data.success) {
                                    Swal.fire('Error', data.error_message, 'error');
                                } else {
                                    Swal.fire('Success', data.message, 'success').then(() => {
                                        location.reload();
                                    });
                                }
                            })
                            .catch(error => {
                                Swal.fire('Error', 'Terjadi kesalahan saat mengirim data.', 'error');
                                console.error('Error:', error);
                            });
                    }
                });
        }

        function initTable(data) {
            return new te.Datatable(
                dataTable, {
                    columns: column,
                    rows: data.map((item) => {
                        const studentClass = classes.find((classItem) => classItem.id === item.kelas_id);
                        const kelasParalel = studentClass ? `${studentClass.kelas}-${studentClass.paralel}` :
                            '-';
                        return {
                            ...item,
                            kehadiran: `Sakit: ${item.sakit || 0}, Izin: ${item.izin || 0}, Alpha: ${item.alpha || 0}`,
                            action: getActionButtons(item.id),
                            rapor: `<button
                                id="rapor-btn"
                                onclick="redirectRapor('${item.id}')"
                                type="button"
                                onclick="edit(this)"
                                data-te-ripple-init
                                data-te-ripple-color="light"
                                class="message-btn inline-block rounded-full bg-green-700 text-white p-1.5 mr-1 uppercase leading-normal">
                                <svg class="w-4 h-4 fill-[#ffffff]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512"><!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M280 64l40 0c35.3 0 64 28.7 64 64l0 320c0 35.3-28.7 64-64 64L64 512c-35.3 0-64-28.7-64-64L0 128C0 92.7 28.7 64 64 64l40 0 9.6 0C121 27.5 153.3 0 192 0s71 27.5 78.4 64l9.6 0zM64 112c-8.8 0-16 7.2-16 16l0 320c0 8.8 7.2 16 16 16l256 0c8.8 0 16-7.2 16-16l0-320c0-8.8-7.2-16-16-16l-16 0 0 24c0 13.3-10.7 24-24 24l-88 0-88 0c-13.3 0-24-10.7-24-24l0-24-16 0zm128-8a24 24 0 1 0 0-48 24 24 0 1 0 0 48z"/></svg>
                            </button>`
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
                    class="message-btn inline-block rounded-full bg-[#f59e0b] text-white p-1.5 mr-1 uppercase leading-normal">
                    <svg class="w-4 h-4 fill-[#ffffff]" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
                        <path d="M410.3 231l11.3-11.3-33.9-33.9-62.1-62.1L291.7 89.8l-11.3 11.3-22.6 22.6L58.6 322.9c-10.4 10.4-18 23.3-22.2 37.4L1 480.7c-2.5 8.4-.2 17.5 6.1 23.7s15.3 8.5 23.7 6.1l120.3-35.4c14.1-4.2 27-11.8 37.4-22.2L387.7 253.7 410.3 231zM160 399.4l-9.1 22.7c-4 3.1-8.5 5.4-13.3 6.9L59.4 452l23-78.1c1.4-4.9 3.8-9.4 6.9-13.3l22.7-9.1v32c0 8.8 7.2 16 16 16h32zM362.7 18.7L348.3 33.2 325.7 55.8 314.3 67.1l33.9 33.9 62.1 62.1 33.9 33.9 11.3-11.3 22.6-22.6 14.5-14.5c25-25 25-65.5 0-90.5L453.3 18.7c-25-25-65.5-25-90.5 0zm-47.4 168l-144 144c-6.2 6.2-16.4 6.2-22.6 0s-6.2-16.4 0-22.6l144-144c6.2-6.2 16.4-6.2 22.6 0s6.2 16.4 0 22.6z"></path>
                    </svg>
                </button>
            `;
        }

        function redirectRapor(data) {
            window.location = '{{ route('teacher.wali.rapor', '') }}' + '/' + data;
        }

        function checkPeriod() {
            var period = $('#period-select').val();
            const isPeriodActive = $('#period-select').find(':selected').data('default') === 1;

            let buttons = document.querySelectorAll('#edit-btn');

            buttons.forEach(button => {
                if (isPeriodActive) {
                    button.classList.remove('disabled', 'opacity-50', 'cursor-not-allowed');
                } else {
                    button.disabled = true;
                    button.classList.add('disabled', 'opacity-50', 'cursor-not-allowed');
                }
            });
        }


        const dataTable = document.getElementById('datatable');
        const students = @json($students);
        const classes = @json($classes);
        var kelas;

        const column = [{
                label: "No",
                field: "no_absen"
            }, {
                label: "No Induk",
                field: "no_induk"
            },
            {
                label: "Nama",
                field: "nama"
            },
            {
                label: "Kehadiran",
                field: "kehadiran"
            },
            {
                label: "Action",
                field: "action"
            },
            {
                label: 'Rapor',
                field: 'rapor'
            }
        ];

        var selected = [];
        var table;
        const kelas_id = @json($kelas_id);

        if (kelas_id)
            table = initTable(students.filter((student) => student.kelas_id == kelas_id))
        else
            table = initTable(students);
    </script>
    <script>
        document.getElementById('period-select').addEventListener('change', async function() {
            dataTable.replaceChildren();
            table = new te.Datatable(dataTable, {
                columns: column,
                rows: students.map(item => {
                    return {
                        ...item
                    }
                })
            }, {
                loading: true
            });

            try {
                // Fetch sequence
                const response = await fetch('{{ route('teacher.wali.students.period', '') }}' +
                    `/${this.value}`, {
                        method: 'GET'
                    });
                if (!response.ok) {
                    const errorData = await response.json();
                    throw new Error(errorData.message);
                }

                const data = await response.json();
                dataTable.replaceChildren();
                if (data.status == 'error') {
                    Swal.fire('Kelas tidak ditemukan', 'Anda mungkin tidak menjadi wali kelas pada periode ini',
                        'info');
                    return;
                }

                table = initTable(data.students);
            } catch (error) {
                Swal.fire('Error', error.message, 'error')
            }
        });

        dataTable.addEventListener('render.te.datatable', function() {
            checkPeriod();
        });
    </script>
@endsection
