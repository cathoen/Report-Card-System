@extends('layout.main')

@section('content')
    <div class="container mx-auto my-10 px-5 py-16 bg-gray-100 rounded-lg shadow-md">
        <div id="subject-container" class="">
        </div>
    </div>
@endsection

@section('script')
    <script>
        function loadSubject(period_id, firstLoad = true) {
            Swal.fire({
                title: "Fetching data...",
                allowOutSideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            fetch('{{ route('teacher.wali.subjects.period', '') }}' + `/${period_id}`, {
                    method: 'GET'
                })
                .then(response => {
                    return response.json();
                })
                .then(result => {
                    Swal.close();
                    var subject_container = document.getElementById('subject-container');
                    if (result.status == 'success') {
                        var subjects = result.subjects;

                        if (subjects != null && subjects.length > 0) {
                            subject_container.className = '';
                            subject_container.classList.add('grid', 'grid-cols-1', 'sm:grid-cols-2',
                                'md:grid-cols-3', 'gap-6');

                            subjects.forEach(subject => {
                                const url =
                                    '{{ route('teacher.wali.sumatif.show', ['subjectId' => '__SUBJECT_ID__', 'kelasId' => '__KELAS_ID__']) }}'
                                    .replace('__SUBJECT_ID__', subject.detail_subject_id)
                                    .replace('__KELAS_ID__', subject.kelas.id);
                                subject_container.insertAdjacentHTML('beforeend', `<div class="bg-white rounded-lg shadow-lg p-5 text-center hover:bg-green-50 transition duration-200">
                            <a href="${url}"
                                class="block">
                                <button
                                    class="bg-green-500 hover:bg-green-600 text-white font-semibold py-3 px-6 rounded-lg transition duration-200 w-full">
                                    ${subject.detail_subject.subject.name}
                                </button>
                            </a>
                        </div>`)
                            });

                            document.getElementById('main-title').textContent += result.kelas.kelas + '-' + result.kelas
                                .paralel;
                        } else {
                            subject_container.className = '';
                            subject_container.classList.add('flex', 'flex-col', 'items-center', 'gap-5');

                            if (firstLoad) {
                                subject_container.innerHTML =
                                    `<h1 class="text-3xl font-bold">Kelas belum diassign !</h1>
                                        <h1 class="text-xl font-bold">Silahkan kontak administrator untuk mengassign kelas !</h1>`;
                            } else {
                                subject_container.innerHTML =
                                    `<h1 class="text-3xl font-bold">Tidak ada data kelas !</h1>`
                            }

                            document.getElementById('main-title').textContent = 'Data mata pelajaran kelas ';
                        }
                    } else {
                        subject_container.className = '';
                        subject_container.classList.add('flex', 'flex-col', 'items-center', 'gap-5');

                        subject_container.innerHTML =
                            `<h1 class="text-3xl font-bold">Anda mungkin tidak menjadi wali kelas pada periode ini !</h1>`;

                        document.getElementById('main-title').textContent = 'Data mata pelajaran kelas ';
                    }
                })
                .catch(error => {
                    Swal.fire('Error', error.message + ', please try again later.', 'error');
                })
        }
    </script>
    <script>
        const period = @json($period);
        loadSubject(period.id);

        document.getElementById('period-select').addEventListener('change', function() {
            document.getElementById('subject-container').innerHTML = '';
            loadSubject(this.value, false);
        });
    </script>
@endsection
