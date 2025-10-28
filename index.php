<?php

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Перезачет</title>
</head>
<body>
	<form action="check_application.php" method="POST">
		<h1>Заявление для перезачета</h1>
		<input type="text" name="name" required placeholder="Введите ФИО (полностью)"></br>
		<input type="text" name="university" required placeholder="Название учреждения по диплому/справке (полностью)"></br>
		<input type="radio" id="spo" name="level" value="СПО" checked>
		<label for="spo">Среднее профессиональное образование</label><br>
		<input type="radio" id="vo" name="level" value="ВО">
		<label for="vo">Высшее (высшее неоконченное) образование</label><br>
		<label for="date_diplom">Дата выдачи диплома/справки</label><br>
		<input type="date" name="date_diplom" required><br>
		<label for="number_diplom">Номер диплома/справки</label><br>
		<input type="text" name="number_diplom" required placeholder="Пример: 117809 1800998"></br>
		<input type="radio" id="budget" name="paid" value="Бюджет" checked>
		<label for="budget">Бюджет</label><br>
		<input type="radio" id="paid" name="paid" value="Платная форма">
		<label for="paid">Платная форма</label><br>
		<label for="city-select">Выберите группу</label><br>
		<select name="group" id="group-select">
			<option value="itit2025">ИТИТ-2025</option>
			<option value="itit2025v">ИТИТ-2025в</option>
			<option value="itit2025z">ИТИТ-2025з</option>
			<option value="itpm2025">ИТПМ-2025</option>
		</select><br>
	    <input type="checkbox" id="riz" name="discipline" value="riz" />
	    <label for="riz">Основы рисунка и живописи</label><br>
	    <input type="checkbox" id="org" name="discipline" value="org" />
	    <label for="org">Основы российской государственности</label><br>
	    <input type="checkbox" id="physical culture" name="discipline" value="music" />
	    <label for="physical culture">Физическая культура и спорт</label><br>
		<br>
		<input type="submit" value="Отправить">
	</form>
</body>
</html>