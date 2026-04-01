@extends('layout.main')

@section('content')
    <div class="w-full flex justify-center mt-16">
        <button type="button" onclick="addToClass()"
            class="flex justify-center w-max rounded bg-primary px-6 pb-2 pt-2.5 me-1 text-xs font-medium uppercase leading-normal text-white shadow-primary-3 transition duration-150 ease-in-out hover:bg-primary-accent-300 hover:shadow-primary-2 focus:bg-primary-accent-300 focus:shadow-primary-2 focus:outline-none focus:ring-0 active:bg-primary-600 active:shadow-primary-2 motion-reduce:transition-none">
            Tambah ke kelas
        </button>
    </div>
    <div class="grid lg:grid-cols-2 gap-5">
        @include('admin.students.components.list-student')

        <div class="list-kelas rounded-lg shadow-xl p-5">
            <h1 class="text-xl font-bold text-center mb-5">Opsi Kelas</h1>
            <hr class="mb-3">
            <div class="list-kelas {{ count($kelas) > 0 ? 'overflow-y-scroll max-h-[400px]' : '' }}">
                @if (count($kelas) > 0)
                    @foreach ($kelas as $k)
                        <div
                            class="flex justify-between items-center p-3 rounded-lg ease-in-out duration-300 hover:bg-slate-100 cursor-pointer">
                            <div class="">
                                <h1 class="text-lg font-bold">{{ $k->kelas }} - {{ $k->paralel }}</h1>
                                <p class="text-sm">{{ count($k->students) }} siswa</p>
                            </div>
                            <input value="{{ $k->id }}"
                                class="radio relative float-left -ms-[1.5rem] me-1 mt-0.5 h-5 w-5 appearance-none rounded-full border-2 border-solid border-secondary-500 before:pointer-events-none before:absolute before:h-4 before:w-4 before:scale-0 before:rounded-full before:bg-transparent before:opacity-0 before:shadow-checkbox before:shadow-transparent before:content-[''] after:absolute after:z-[1] after:block after:h-4 after:w-4 after:rounded-full after:content-[''] checked:border-primary checked:before:opacity-[0.16] checked:after:absolute checked:after:left-1/2 checked:after:top-1/2 checked:after:h-[0.625rem] checked:after:w-[0.625rem] checked:after:rounded-full checked:after:border-primary checked:after:bg-primary checked:after:content-[''] checked:after:[transform:translate(-50%,-50%)] hover:cursor-pointer hover:before:opacity-[0.04] hover:before:shadow-black/60 focus:shadow-none focus:outline-none focus:ring-0 focus:before:scale-100 focus:before:opacity-[0.12] focus:before:shadow-black/60 focus:before:transition-[box-shadow_0.2s,transform_0.2s] checked:focus:border-primary checked:focus:before:scale-100 checked:focus:before:shadow-checkbox checked:focus:before:transition-[box-shadow_0.2s,transform_0.2s] rtl:float-right"
                                type="radio" name="flexRadioDefault" id="radioDefault" />
                        </div>
                    @endforeach
                @else
                    <h1 class="text-xl font-bold text-center">Data kelas tidak ditemukan.</h1>
                @endif
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('js/swal.js') }}"></script>
    <script>
        function checkBoxChange(checkElement) {
            var student;
            if (checkElement.checked) {
                student = studentShow.find(item => item.id == checkElement.value);
                student.value = 1;
                checkElement.parentElement.classList.add('bg-slate-100');
            } else {
                student = studentShow.find(item => item.id == checkElement.value);
                student.value = 0;
                checkElement.parentElement.classList.remove('bg-slate-100');
            }

            var checkedstudents = studentShow.filter(item => item.value == 1);

            if (checkedstudents.length > 0) {
                document.querySelector('.selected-items').innerHTML =
                    `<div class="flex items-center justify-center mb-3">
                            <h1 class="text-md font-bold text-center me-3">Items selected: ${checkedstudents.length}</h1>
                        </div>`;
            } else {
                document.querySelector('.selected-items').innerHTML = ``;
            }
        }

        function addToClass() {
            const radio = document.querySelector('.radio:checked');

            if (studentShow.filter(item => item.value == 1).length <= 0) {
                Swal.fire('Error', 'Silahkan pilih siswa terlebih dahulu!', 'error');
                return;
            }

            if (!radio) {
                Swal.fire('Error', 'Silahkan pilih kelas terlebih dahulu !', 'error');
                return;
            }

            const kelas = @json($kelas);
            const chosenKelas = kelas.find(item => item.id == radio.value);

            Swal.fire({
                icon: 'info',
                title: 'Are you sure ?',
                text: `Yakin ingin menambahkan ${studentShow.filter(item => item.value == 1).length} ke kelas ${chosenKelas.kelas}-${chosenKelas.paralel} ?`,
                showCancelButton: true,
                confirmButtonText: 'Yakin!'
            }).then(result => {
                if (result.isConfirmed) {
                    fetch('{{ route('admin.students.store.class') }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'content-type': 'application/json'
                            },
                            body: JSON.stringify({
                                students: studentShow.filter(item => item.value == 1).map(item => ({
                                    id: item.id,
                                    nama: item.nama
                                })),
                                kelas: radio.value
                            })
                        })
                        .then(response => {
                            return response.json()
                                .then(data => {
                                    if (data.success) {
                                        successSwal(data.message);
                                    } else {
                                        errorSwal(data.error_message);
                                    }
                                })
                        })
                }
            })
        }
    </script>
@endsection
