<h2>Тестовое задание: UTM-данные</h2>

<ul>
<?php foreach ($tree as $source => $mediums): ?>
    <li>
        <strong><?= h($source) ?></strong>
        <ul>
        <?php foreach ($mediums as $medium => $campaigns): ?>
            <li>
                <?= h($medium) ?>
                <ul>
                <?php foreach ($campaigns as $campaign => $contents): ?>
                    <li>
                        <?= h($campaign) ?>
                        <ul>
                        <?php foreach ($contents as $content => $terms): ?>
                            <li>
                                <?= h($content) ?>
                                <ul>
                                <?php foreach ($terms as $term): ?>
                                    <li>
                                        <?= $term !== null ? h($term) : '<span style="color:#999">[NULL]</span>' ?>
                                    </li>
                                <?php endforeach; ?>
                                </ul>
                            </li>
                        <?php endforeach; ?>
                        </ul>
                    </li>
                <?php endforeach; ?>
                </ul>
            </li>
        <?php endforeach; ?>
        </ul>
    </li>
<?php endforeach; ?>
</ul>

<div class="paging">
    <?= $this->Paginator->prev('« Назад') ?>
    <?= $this->Paginator->numbers() ?>
    <?= $this->Paginator->next('Вперёд »') ?>
</div>
