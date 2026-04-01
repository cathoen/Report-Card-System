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
    <button type="button" data-twe-ripple-init data-twe-ripple-color="light" onclick="create()"
        class="!fixed z-50 bottom-5 end-5 rounded-full bg-[#229656] p-4 text-sm font-medium uppercase leading-tight text-white shadow-white shadow-lg transition duration-300 ease-in-out hover:bg-[#229656b3] hover:shadow-white hover:shadow-xl focus:outline-none focus:ring-0 active:shadow-lg">
        <div class="flex gap-3 items-center justify-center">
            <svg class="w-5 h-5" fill="#ffffff" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                <path
                    d="M464 256A208 208 0 1 1 48 256a208 208 0 1 1 416 0zM0 256a256 256 0 1 0 512 0A256 256 0 1 0 0 256zM232 120l0 136c0 8 4 15.5 10.7 20l96 64c11 7.4 25.9 4.4 33.3-6.7s4.4-25.9-6.7-33.3L280 243.2 280 120c0-13.3-10.7-24-24-24s-24 10.7-24 24z" />
            </svg>
            Tambah periode baru
        </div>
    </button>
@endsection
@section('script')
    <script>
        function setActive(id) {
            fetch(`{{ route('admin.periods.update', '') }}/${id}`, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => {
                    return response.json();
                })
                .then(result => {
                    console.log(result);

                    if (result.success) {
                        Swal.fire('Success', result.message, 'success').then((result) => location.reload());
                    } else {
                        Swal.fire('Error', result.error_message, 'error');
                    }
                })
                .catch(error => {
                    Swal.fire('Error', error.message, 'error');
                })
        }

        function create() {
            Swal.fire({
                title: 'Anda yakin?',
                text: 'Menambah semester baru berarti menyelesaikan semester lama',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yakin!'
            }).then(result => {
                if (result.isConfirmed) {
                    fetch(`{{ route('admin.periods.store', '') }}`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            }
                        })
                        .then(response => {
                            return response.json();
                        })
                        .then(result => {
                            if (result.success) {
                                Swal.fire('Success', result.message, 'success').then(result => location
                                    .reload());
                            } else {
                                Swal.fire('Error', result.error_message, 'error');
                            }
                        })
                        .catch(error => {
                            Swal.fire('Error', error.message, 'error');
                        })
                }
            })
        }
    </script>
    <script>
        const dataTable = document.getElementById('datatable');
        const periods = @json($periods);

        const column = [{
                label: "No",
                field: "no",
                sort: true
            },
            {
                label: "Periode",
                field: "period",
                sort: true
            }, {
                label: "Action",
                field: "action",
                sort: true
            }
        ];

        const table = new te.Datatable(
            dataTable, {
                columns: column,
                rows: periods.map((item, index) => {
                    return {
                        no: index + 1,
                        period: item.year + ' Semester ' + item.semester,
                        action: item.default == 0 ? `<button type="button" onclick="setActive('${item.id}')"
                                class="inline-block rounded bg-primary ms-2 px-6 pb-2 pt-2.5 text-xs font-medium uppercase leading-normal text-white shadow-primary-3 transition duration-150 ease-in-out hover:bg-primary-accent-300 hover:shadow-primary-2 focus:bg-primary-accent-300 focus:shadow-primary-2 focus:outline-none focus:ring-0 active:bg-primary-600 active:shadow-primary-2 motion-reduce:transition-none">
                                Set active
                            </button>` : '<h1 class="font-bold text-lg text-red-500">Active</h1>',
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
    </script>
@endsection
