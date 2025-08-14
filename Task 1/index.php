<?php
$knowledgeBase = [
    'Тема 1' => [
        'Подтема 1.1' => 'Некий текст, привязанный к Подтеме 1.1',
        'Подтема 1.2' => 'Некий текст, привязанный к Подтеме 1.2',
        'Подтема 1.3' => 'Некий текст, привязанный к Подтеме 1.3'
    ],
    'Тема 2' => [
        'Подтема 2.1' => 'Некий текст, привязанный к Подтеме 2.1',
        'Подтема 2.2' => 'Некий текст, привязанный к Подтеме 2.2',
        'Подтема 2.3' => 'Некий текст, привязанный к Подтеме 2.3'
    ]
];

$defaultTheme = array_key_first($knowledgeBase);
$defaultSubtheme = array_key_first($knowledgeBase[$defaultTheme]);
$totalRows = array_sum(array_map('count', $knowledgeBase));
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>База знаний</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .active-cell {
            background-color: yellow !important;
        }

        td {
            cursor: pointer;
            vertical-align: middle;
        }

        .content-cell {
            text-align: left;
            vertical-align: top;
        }
    </style>
</head>

<body class="p-4">
    <table class="table table-bordered align-middle text-center">
        <thead class="table-light">
            <tr>
                <th>Тема</th>
                <th>Подтема</th>
                <th>Содержимое</th>
            </tr>
        </thead>

        <tbody>
            <?php $firstRow = true; ?>

            <?php foreach ($knowledgeBase as $theme => $subthemes) { ?>
                <?php
                $rowspan = count($subthemes);
                $firstSubtheme = true;
                ?>

                <?php foreach ($subthemes as $subtheme => $content) { ?>
                    <tr>
                        <?php if ($firstSubtheme) { ?>
                            <td rowspan="<?= $rowspan ?>"
                                class="theme-cell <?= ($theme === $defaultTheme) ? 'active-cell' : '' ?>"
                                data-theme="<?= htmlspecialchars($theme) ?>">
                                <?= htmlspecialchars($theme) ?>
                            </td>

                            <?php $firstSubtheme = false; ?>
                        <?php } ?>

                        <td class="subtheme-cell <?= ($theme === $defaultTheme && $subtheme === $defaultSubtheme) ? 'active-cell' : '' ?>"
                            data-theme="<?= htmlspecialchars($theme) ?>"
                            data-subtheme="<?= htmlspecialchars($subtheme) ?>">
                            <?= htmlspecialchars($subtheme) ?>
                        </td>

                        <?php if ($firstRow) { ?>
                            <td rowspan="<?= $totalRows ?>" class="content-cell" id="content-cell">
                                <?= htmlspecialchars($knowledgeBase[$defaultTheme][$defaultSubtheme]) ?>
                            </td>

                            <?php $firstRow = false; ?>
                        <?php } ?>
                    </tr>
                <?php } ?>
            <?php } ?>
        </tbody>
    </table>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const kb = <?= json_encode($knowledgeBase, JSON_UNESCAPED_UNICODE) ?>;
            const themes = document.querySelectorAll('.theme-cell');
            const subthemes = document.querySelectorAll('.subtheme-cell');
            const contentCell = document.getElementById('content-cell');

            let currentTheme = '<?= $defaultTheme ?>';
            let currentSubtheme = '<?= $defaultSubtheme ?>';

            function updateTable() {
                document.querySelectorAll('.active-cell').forEach(el => el.classList.remove('active-cell'));

                themes.forEach(themeEl => {
                    if (themeEl.dataset.theme === currentTheme) {
                        themeEl.classList.add('active-cell');
                    }
                });

                subthemes.forEach(subEl => {
                    if (subEl.dataset.theme === currentTheme && subEl.dataset.subtheme === currentSubtheme) {
                        subEl.classList.add('active-cell');
                    }
                });

                contentCell.textContent = kb[currentTheme][currentSubtheme];
            }

            themes.forEach(themeEl => {
                themeEl.addEventListener('click', function() {
                    currentTheme = this.dataset.theme;
                    currentSubtheme = Object.keys(kb[currentTheme])[0];
                    updateTable();
                });
            });

            subthemes.forEach(subEl => {
                subEl.addEventListener('click', function() {
                    currentTheme = this.dataset.theme;
                    currentSubtheme = this.dataset.subtheme;
                    updateTable();
                });
            });
        });
    </script>
</body>

</html>