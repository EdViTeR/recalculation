<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Заявление на Перезачет</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        primaryGreen: '#bdff00',
                        darkBg: '#000000',
                        cardBg: '#1a1a1a', // Немного светлее черного, чтобы форма выделялась
                        inputBg: '#333333',
                        inputBorder: '#666666',
                        inputText: '#ffffff',
                        placeholderText: '#cccccc',
                    },
                }
            }
        }
    </script>

</head>
<body class="p-4 sm:p-8 flex justify-center items-start min-h-screen">

<div class="w-full max-w-4xl bg-cardBg p-6 sm:p-10 rounded-xl shadow-2xl space-y-8">
    <h1 class="text-3xl sm:text-4xl font-extrabold text-primaryGreen text-center mb-10">Заявление на Перезачет Дисциплин</h1>

    <!-- <form id="transferApplicationForm" onsubmit="handleFormSubmit(event)" action="check_application.php"> -->
    <form id="transferApplicationForm" action="check_application.php" method="POST">

        <!-- Секция 1: Основные данные заявителя и учреждения -->
        <section class="space-y-6 pb-8 border-b border-gray-800">
            <h2 class="text-2xl font-semibold text-primaryGreen">Личные и учебные данные</h2>

            <!-- ФИО -->
            <div>
                <label for="fio" class="label-style">ФИО полностью</label><br>
                <input type="text" id="fio" name="fio" placeholder="Иванов Иван Иванович" required class="input-field">
            </div>

            <!-- Название учебного заведения -->
            <div>
                <label for="institutionName" class="label-style">Название учебного заведения, где изучалась дисциплина</label><br>
                <textarea type="text" id="institutionName" name="institutionName" placeholder="Например, Московский Университет" required class="input-field"></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Уровень образования -->
                <div>
                    <label for="educationLevel" class="label-style">Уровень образования</label>
                    <select id="educationLevel" name="educationLevel" required class="input-field appearance-none">
                        <option value="" disabled selected>Выберите уровень</option>
                        <option value="spo">СПО (Среднее профессиональное)</option>
                        <option value="vo">ВО (Высшее)</option>
                    </select>
                </div>

                <!-- Дата выдачи диплома/справки -->
                <div>
                    <label for="diplomaDate" class="label-style">Дата выдачи документа</label><br>
                    <input type="date" id="diplomaDate" name="diplomaDate" required class="input-field">
                </div>
            </div>

            <!-- Номер диплома/справки -->
            <div>
                <label for="diplomaNumber" class="label-style">Номер диплома или справки</label><br>
                <input type="text" id="diplomaNumber" name="diplomaNumber" placeholder="Серия и номер документа" required class="input-field">
            </div>
        </section>

        <!-- Секция 2: Зависимые списки для дисциплины -->
        <section class="space-y-6 pt-8 pb-8 border-b border-gray-800">
            <h2 class="text-2xl font-semibold text-primaryGreen">Выбор дисциплины для перезачета</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- 7. Группа -->
                <div>
                    <label for="group" class="label-style">Группа (Текущая)</label><br>
                    <select id="group" name="group" required class="input-field appearance-none">
                        <option value="" disabled selected>Выберите группу</option>
                        <!-- Заполняется JS -->
                    </select>
                </div>

                <!-- 8. Учебный план (автоматически определяется) -->
                <div>
                    <label for="curriculumDisplay" class="label-style">Учебный план (по группе)</label>
                    <input type="text" id="curriculumDisplay" name="curriculumDisplay" readonly
                           value="Сначала выберите группу"
                           class="input-field readonly-field" />
                    <!-- Скрытое поле для передачи данных плана -->
                    <input type="hidden" id="curriculum" name="curriculum" value="" />
                </div>
            </div>

            <!-- 9. Форма обучения (Перенесено) -->
            <div>
                <label for="studyForm" class="label-style">Форма обучения (у нас)</label><br>
                <select id="studyForm" name="studyForm" required class="input-field appearance-none">
                    <option value="" disabled selected>Выберите форму</option>
                    <option value="och">Очная</option>
                    <option value="vech">Вечерняя</option>
                    <option value="zaoch">Заочная</option>
                </select>
            </div>


            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- 10. Семестр (1-8) -->
                <div>
                    <label for="semester" class="label-style">Семестр</label><br>
                    <select id="semester" name="semester" required disabled class="input-field appearance-none">
                        <option value="" disabled selected>Сначала выберите группу</option>
                        <!-- Заполняется JS -->
                    </select>
                </div>

                <!-- 11. Дисциплина (зависит от учебного плана и семестра) -->
                <div>
                    <label for="discipline" class="label-style">Дисциплина</label><br>
                    <select id="discipline" name="discipline" required disabled class="input-field appearance-none">
                        <option value="" disabled selected>Сначала выберите семестр</option>
                        <!-- Заполняется JS -->
                    </select>
                </div>
            </div>
        </section>

        <!-- Секция 3: Прикрепление файлов -->
        <section class="space-y-4 pt-8 pb-8">
            <h2 class="text-2xl font-semibold text-primaryGreen">Прикрепление подтверждающих документов</h2>

            <div>
                <label for="fileAttachment" class="label-style flex justify-between items-center">
                    <span>Выберите файлы (сканы диплома/справки, учебные программы)</span>
                    <span id="fileCountText" class="text-xs font-normal text-gray-400">0 / 10 файлов</span>
                </label>
                <input type="file" id="fileAttachment" name="fileAttachment" multiple accept="image/*,application/pdf"
                       onchange="validateFiles(this)"
                       class="block w-full text-sm text-gray-300
                              file:mr-4 file:py-2 file:px-4
                              file:rounded-full file:border-0
                              file:text-sm file:font-semibold
                              file:bg-primaryGreen file:text-black
                              hover:file:bg-green-300 transition duration-150 ease-in-out">
                <p id="fileError" class="mt-2 text-sm text-red-400 hidden">Максимальное количество файлов — 10.</p>
            </div>
        </section>

        <!-- Сообщение о результате и кнопка отправки -->
        <div id="statusMessage" class="hidden p-4 mt-6 rounded-lg text-center font-semibold" role="alert"></div>
        	<button type="submit" id="submitButton" class="w-full py-3 mt-8 bg-primaryGreen text-black font-bold text-lg rounded-xl hover:bg-green-600 focus:outline-none focus:ring-4 focus:ring-primaryGreen focus:ring-opacity-50 transition duration-300 ease-in-out shadow-lg shadow-primaryGreen disabled:bg-gray-700 disabled:text-gray-400">
            Отправить Заявление
        </button>

    </form>
</div>

<script>
    // --- Моделирование данных для связанных списков ---
    const academicData = {
        "ИВ-22": { // Группа
            "09.03.01 Информатика и ВТ": { // Учебный план (Curriculum) - АВТОМАТИЧЕСКИЙ ВЫБОР
                1: ["Математика", "Физика", "Программирование (База)"],
                2: ["ООП", "Дискретная математика", "Алгоритмы и структуры данных"],
                3: ["Базы данных", "Теория вероятностей"],
                4: ["Сетевые технологии", "Операционные системы"],
            },
            "10.03.01 Информационная безопасность": { // Второй план игнорируется для целей формы
                1: ["Криптография", "Теория информации"],
                2: ["Безопасность сетей", "Право"],
                3: ["Аудит ИБ", "Защита ПО"],
                4: ["Основы системного анализа"],
            }
        },
        "ЭК-23": { // Группа
            "38.03.02 Менеджмент": { // АВТОМАТИЧЕСКИЙ ВЫБОР
                1: ["Экономика", "Бухгалтерский учет"],
                2: ["Маркетинг", "Финансы"],
                3: ["Логистика", "Управление персоналом"],
            },
            "38.03.01 Экономика": {
                1: ["Микроэкономика", "Макроэкономика"],
                2: ["Эконометрика", "Международные отношения"],
                3: ["История экономических учений"],
            }
        },
        "ЮР-21": { // Группа
            "40.03.01 Юриспруденция": { // АВТОМАТИЧЕСКИЙ ВЫБОР
                1: ["Теория государства и права", "Римское право"],
                2: ["Конституционное право", "Административное право"],
                3: ["Гражданское право", "Уголовное право"],
            }
        }
    };

    const semesterCount = 8; // Максимальное количество семестров

    // --- DOM Элементы ---
    const groupSelect = document.getElementById('group');
    const curriculumDisplay = document.getElementById('curriculumDisplay'); // Read-only display
    const curriculumHidden = document.getElementById('curriculum'); // Hidden field for form submission
    const semesterSelect = document.getElementById('semester');
    const disciplineSelect = document.getElementById('discipline');
    const fileInput = document.getElementById('fileAttachment');
    const fileCountText = document.getElementById('fileCountText');
    const fileError = document.getElementById('fileError');
    const statusMessage = document.getElementById('statusMessage');

    // --- Вспомогательные функции ---

    /**
     * Очищает и заполняет `<select>` новыми опциями.
     * @param {HTMLSelectElement} selectElement Элемент для заполнения.
     * @param {Object} options Объект или массив для создания опций.
     * @param {string} defaultText Текст для первой, неактивной опции.
     */
    function populateSelect(selectElement, options, defaultText) {
        selectElement.innerHTML = `<option value="" disabled selected>${defaultText}</option>`;
        selectElement.disabled = true;

        const keys = Array.isArray(options) ? options : Object.keys(options);

        if (keys.length > 0) {
            keys.forEach(key => {
                const option = document.createElement('option');
                option.value = key;
                option.textContent = key;
                selectElement.appendChild(option);
            });
            selectElement.disabled = false;
        }
    }

    /**
     * Устанавливает состояние select'а, когда он неактивен.
     * @param {HTMLSelectElement} selectElement Элемент для установки.
     * @param {string} defaultText Текст для неактивной опции.
     */
    function setInactiveSelect(selectElement, defaultText) {
        selectElement.innerHTML = `<option value="" disabled selected>${defaultText}</option>`;
        selectElement.disabled = true;
    }

    // --- Логика Связанных Списков ---

    function initForm() {
        // 1. Инициализация Групп
        populateSelect(groupSelect, academicData, 'Выберите группу');

        // 2. Инициализация Семестров
        const semesters = [];
        for (let i = 1; i <= semesterCount; i++) {
            semesters.push(i.toString());
        }
        // Семестр остается неактивным до выбора группы
        populateSelect(semesterSelect, semesters, 'Сначала выберите группу');
        semesterSelect.disabled = true;
        
        // Установка неактивного состояния для Дисциплины
        setInactiveSelect(disciplineSelect, 'Сначала выберите семестр');
    }

    // Обработчик изменения Группы
    groupSelect.addEventListener('change', () => {
        const selectedGroup = groupSelect.value;
        const curricula = academicData[selectedGroup];
        
        // Сброс полей
        setInactiveSelect(semesterSelect, 'Сначала выберите группу');
        setInactiveSelect(disciplineSelect, 'Сначала выберите семестр');
        curriculumDisplay.value = 'Сначала выберите группу';
        curriculumHidden.value = '';

        if (curricula) {
            // 1. АВТОМАТИЧЕСКИЙ ВЫБОР УЧЕБНОГО ПЛАНА (берется первый ключ)
            const curriculumKeys = Object.keys(curricula);
            const autoSelectedCurriculum = curriculumKeys[0];
            
            // Обновляем отображаемое и скрытое поле
            curriculumDisplay.value = autoSelectedCurriculum;
            curriculumHidden.value = autoSelectedCurriculum;
            
            // 2. Активируем Семестр
            const semesters = [];
            for (let i = 1; i <= semesterCount; i++) {
                semesters.push(i.toString());
            }
            populateSelect(semesterSelect, semesters, 'Выберите семестр');
            semesterSelect.value = ""; // Сброс выбранного значения
            
            // 3. Обновляем Дисциплину, если Семестр уже был выбран (хотя он сбросился)
            updateDiscipline();
        }
    });

    // Обработчик изменения Семестра
    semesterSelect.addEventListener('change', updateDiscipline);

    function updateDiscipline() {
        const selectedGroup = groupSelect.value;
        // Учебный план берется из скрытого поля, он уже определен
        const selectedCurriculum = curriculumHidden.value;
        const selectedSemester = semesterSelect.value;

        // Сбрасываем Дисциплину
        setInactiveSelect(disciplineSelect, 'Сначала выберите семестр');

        if (selectedGroup && selectedCurriculum && selectedSemester) {
            const curriculumData = academicData[selectedGroup][selectedCurriculum];

            if (curriculumData) {
                // Преобразуем ключ семестра в число
                const semesterKey = parseInt(selectedSemester, 10);
                const disciplines = curriculumData[semesterKey] || [];

                populateSelect(disciplineSelect, disciplines, 'Выберите дисциплину');
            }
        }
    }


    // --- Логика Прикрепления Файлов ---

    function validateFiles(input) {
        const files = input.files;
        const maxFiles = 10;
        const currentCount = files.length;

        fileCountText.textContent = `${currentCount} / ${maxFiles} файлов`;

        if (currentCount > maxFiles) {
            // Ошибка: слишком много файлов. Нужно очистить или ограничить.
            input.value = ''; // Сброс выбранных файлов
            fileCountText.textContent = `0 / ${maxFiles} файлов`;
            fileError.textContent = `Вы выбрали ${currentCount} файлов. Максимальное количество — ${maxFiles}. Пожалуйста, выберите не более 10.`;
            fileError.classList.remove('hidden');
        } else {
            fileError.classList.add('hidden');
        }
    }

    // --- Обработка Отправки Формы ---

    function handleFormSubmit(event) {
        event.preventDefault();

        // Проверка на ошибки прикрепления файлов перед отправкой
        if (fileInput.files.length > 10) {
            fileError.classList.remove('hidden');
            return;
        }

        const formData = new FormData(event.target);
        const data = {};
        // Используем curriculumHidden.value для корректного значения учебного плана
        data['curriculum'] = curriculumHidden.value;
        
        for (let [key, value] of formData.entries()) {
             // Игнорируем поле отображения, так как его значение не должно быть отправлено
            if (key !== 'curriculumDisplay') {
                data[key] = value;
            }
        }

        // Логика обработки файлов
        const fileList = [];
        for (let i = 0; i < fileInput.files.length; i++) {
            fileList.push(fileInput.files[i].name);
        }

        data['files'] = fileList;

        console.log("--- Данные Заявления Готовы к Отправке ---");
        console.log(JSON.stringify(data, null, 2));

        // Симуляция успешной отправки
        const submitButton = document.getElementById('submitButton');
        submitButton.disabled = true;
        submitButton.textContent = 'Отправка...';

        // Имитация задержки отправки
        setTimeout(() => {
            statusMessage.classList.remove('hidden');
            statusMessage.classList.remove('bg-red-400', 'text-red-900'); // Обновлены классы
            statusMessage.classList.add('bg-green-600', 'text-black'); // Новые классы для успеха
            statusMessage.textContent = '✅ Заявление успешно отправлено! Мы свяжемся с вами в ближайшее время.';

            submitButton.textContent = 'Заявление Отправлено';
            submitButton.classList.remove('hover:bg-green-600');
            submitButton.classList.add('bg-gray-700', 'disabled:bg-gray-700', 'text-gray-400', 'cursor-not-allowed');
            
        }, 2000);
    }

    // Инициализация формы при загрузке страницы
    window.onload = initForm;
</script>

</body>
</html>