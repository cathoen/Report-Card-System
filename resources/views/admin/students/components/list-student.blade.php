<div class="rounded-lg shadow-xl p-5">
    <h1 class="text-xl font-bold text-center mb-5">Siswa</h1>
    <div class="selected-items"></div>
    <input type="text" id="student-search" onkeyup="searchStudent(this)"
        class="w-full relative m-0 -mr-0.5 mb-5 block min-w-0 flex-auto rounded border border-solid border-neutral-300 bg-white bg-clip-padding px-3 py-[0.25rem] text-base font-normal leading-[1.6] text-neutral-700 outline-none transition duration-200 ease-in-out focus:z-[3] focus:border-primary focus:text-neutral-700 focus:shadow-[inset_0_0_0_1px_rgb(59,113,202)] focus:outline-none"
        placeholder="Search" aria-label="Search" aria-describedby="button-addon1" />

    <div class="list-student {{ count($students) > 0 ? 'overflow-y-scroll max-h-[400px]' : '' }}">
        @if (count($students) > 0)
            @foreach ($students as $student)
                <div
                    class="flex justify-between items-center p-3 rounded-lg ease-in-out duration-300 hover:bg-slate-100 cursor-pointer">
                    <div class="">
                        <h1 class="text-lg font-bold">{{ $student->nama }}</h1>
                        @if (isset($extras))
                            <div class="flex items-center">
                                @foreach ($student->extracurriculars as $extra)
                                    <h1
                                        class="w-max rounded-full bg-opacity-20 bg-green-500 text-[#000000] px-[0.65em] pb-[0.25em] pt-[0.35em] text-start text-[0.75em] font-bold leading-none">
                                        {{ $extra->name }}
                                    </h1>
                                @endforeach
                            </div>
                        @endif
                        <p class="text-sm">{{ $student->no_induk }}</p>
                    </div>
                    <input
                        class="checkbox relative float-left -ms-[1.5rem] me-[6px] mt-[0.15rem] h-[1.125rem] w-[1.125rem] appearance-none rounded-[0.25rem] border-[0.125rem] border-solid border-secondary-500 outline-none before:pointer-events-none before:absolute before:h-[0.875rem] before:w-[0.875rem] before:scale-0 before:rounded-full before:bg-transparent before:opacity-0 before:shadow-checkbox before:shadow-transparent before:content-[''] checked:border-primary checked:bg-primary checked:before:opacity-[0.16] checked:after:absolute checked:after:-mt-px checked:after:ms-[0.25rem] checked:after:block checked:after:h-[0.8125rem] checked:after:w-[0.375rem] checked:after:rotate-45 checked:after:border-[0.125rem] checked:after:border-l-0 checked:after:border-t-0 checked:after:border-solid checked:after:border-white checked:after:bg-transparent checked:after:content-[''] hover:cursor-pointer hover:before:opacity-[0.04] hover:before:shadow-black/60 focus:shadow-none focus:transition-[border-color_0.2s] focus:before:scale-100 focus:before:opacity-[0.12] focus:before:shadow-black/60 focus:before:transition-[box-shadow_0.2s,transform_0.2s] focus:after:absolute focus:after:z-[1] focus:after:block focus:after:h-[0.875rem] focus:after:w-[0.875rem] focus:after:rounded-[0.125rem] focus:after:content-[''] checked:focus:before:scale-100 checked:focus:before:shadow-checkbox checked:focus:before:transition-[box-shadow_0.2s,transform_0.2s] checked:focus:after:-mt-px checked:focus:after:ms-[0.25rem] checked:focus:after:h-[0.8125rem] checked:focus:after:w-[0.375rem] checked:focus:after:rotate-45 checked:focus:after:rounded-none checked:focus:after:border-[0.125rem] checked:focus:after:border-l-0 checked:focus:after:border-t-0 checked:focus:after:border-solid checked:focus:after:border-white checked:focus:after:bg-transparent rtl:float-right"
                        type="checkbox" value="{{ $student->id }}" onchange="checkBoxChange(this)"
                        id="checkboxDefault" />
                </div>
            @endforeach
        @else
            <h1 class="font-bold text-xl flex justify-center h-full items-center">Data siswa tidak ditemukan.</h1>
        @endif
    </div>
</div>

<script>
    const students = @json($students);

    var studentShow = students.map(student => ({
        id: student.id,
        nama: student.nama,
        value: 0
    }));

    function searchStudent(element) {
        const barangs = @json($students);
        const input = element.value;

        const studentContainer = document.querySelector('.list-student');

        var body = '';
        students.forEach(student => {
            if (student.nama.toUpperCase().indexOf(input.toUpperCase()) > -1) {
                var isChecked = studentShow.find(item => item.id == student.id).value;

                // kalo 1 brarti checked
                if (isChecked == 1) {
                    body += `<div
                            class="flex justify-between items-center p-3 rounded-lg ease-in-out duration-300 hover:bg-slate-100 bg-slate-100 cursor-pointer">
                            <div class="">
                                <h1 class="text-lg font-bold">${student.nama}</h1>
                                <p class="text-sm">${student.no_induk}</p>
                            </div>
                            <input
                                class="checkbox relative float-left -ms-[1.5rem] me-[6px] mt-[0.15rem] h-[1.125rem] w-[1.125rem] appearance-none rounded-[0.25rem] border-[0.125rem] border-solid border-secondary-500 outline-none before:pointer-events-none before:absolute before:h-[0.875rem] before:w-[0.875rem] before:scale-0 before:rounded-full before:bg-transparent before:opacity-0 before:shadow-checkbox before:shadow-transparent before:content-[''] checked:border-primary checked:bg-primary checked:before:opacity-[0.16] checked:after:absolute checked:after:-mt-px checked:after:ms-[0.25rem] checked:after:block checked:after:h-[0.8125rem] checked:after:w-[0.375rem] checked:after:rotate-45 checked:after:border-[0.125rem] checked:after:border-l-0 checked:after:border-t-0 checked:after:border-solid checked:after:border-white checked:after:bg-transparent checked:after:content-[''] hover:cursor-pointer hover:before:opacity-[0.04] hover:before:shadow-black/60 focus:shadow-none focus:transition-[border-color_0.2s] focus:before:scale-100 focus:before:opacity-[0.12] focus:before:shadow-black/60 focus:before:transition-[box-shadow_0.2s,transform_0.2s] focus:after:absolute focus:after:z-[1] focus:after:block focus:after:h-[0.875rem] focus:after:w-[0.875rem] focus:after:rounded-[0.125rem] focus:after:content-[''] checked:focus:before:scale-100 checked:focus:before:shadow-checkbox checked:focus:before:transition-[box-shadow_0.2s,transform_0.2s] checked:focus:after:-mt-px checked:focus:after:ms-[0.25rem] checked:focus:after:h-[0.8125rem] checked:focus:after:w-[0.375rem] checked:focus:after:rotate-45 checked:focus:after:rounded-none checked:focus:after:border-[0.125rem] checked:focus:after:border-l-0 checked:focus:after:border-t-0 checked:focus:after:border-solid checked:focus:after:border-white checked:focus:after:bg-transparent rtl:float-right"
                                type="checkbox" value="${student.id}" onchange="checkBoxChange(this)" id="checkboxDefault" checked />
                        </div>`
                } else {
                    body += `<div
                            class="flex justify-between items-center p-3 rounded-lg ease-in-out duration-300 hover:bg-slate-100 cursor-pointer">
                            <div class="">
                                <h1 class="text-lg font-bold">${student.nama}</h1>
                                <p class="text-sm">${student.no_induk}</p>
                            </div>
                            <input
                                class="checkbox relative float-left -ms-[1.5rem] me-[6px] mt-[0.15rem] h-[1.125rem] w-[1.125rem] appearance-none rounded-[0.25rem] border-[0.125rem] border-solid border-secondary-500 outline-none before:pointer-events-none before:absolute before:h-[0.875rem] before:w-[0.875rem] before:scale-0 before:rounded-full before:bg-transparent before:opacity-0 before:shadow-checkbox before:shadow-transparent before:content-[''] checked:border-primary checked:bg-primary checked:before:opacity-[0.16] checked:after:absolute checked:after:-mt-px checked:after:ms-[0.25rem] checked:after:block checked:after:h-[0.8125rem] checked:after:w-[0.375rem] checked:after:rotate-45 checked:after:border-[0.125rem] checked:after:border-l-0 checked:after:border-t-0 checked:after:border-solid checked:after:border-white checked:after:bg-transparent checked:after:content-[''] hover:cursor-pointer hover:before:opacity-[0.04] hover:before:shadow-black/60 focus:shadow-none focus:transition-[border-color_0.2s] focus:before:scale-100 focus:before:opacity-[0.12] focus:before:shadow-black/60 focus:before:transition-[box-shadow_0.2s,transform_0.2s] focus:after:absolute focus:after:z-[1] focus:after:block focus:after:h-[0.875rem] focus:after:w-[0.875rem] focus:after:rounded-[0.125rem] focus:after:content-[''] checked:focus:before:scale-100 checked:focus:before:shadow-checkbox checked:focus:before:transition-[box-shadow_0.2s,transform_0.2s] checked:focus:after:-mt-px checked:focus:after:ms-[0.25rem] checked:focus:after:h-[0.8125rem] checked:focus:after:w-[0.375rem] checked:focus:after:rotate-45 checked:focus:after:rounded-none checked:focus:after:border-[0.125rem] checked:focus:after:border-l-0 checked:focus:after:border-t-0 checked:focus:after:border-solid checked:focus:after:border-white checked:focus:after:bg-transparent rtl:float-right"
                                type="checkbox" value="${student.id}" onchange="checkBoxChange(this)" id="checkboxDefault" />
                        </div>`
                }
            }
        });

        studentContainer.innerHTML = body;
    }
</script>
