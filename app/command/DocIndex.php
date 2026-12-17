<?php
declare(strict_types=1);

namespace app\command;

use app\service\DocLibrary;
use app\service\SchemaService;
use think\console\Command;
use think\console\Input;
use think\console\input\Option;
use think\console\Output;

class DocIndex extends Command
{
    protected function configure()
    {
        $this->setName('doc:index')
            ->addOption('force', null, Option::VALUE_NONE, '强制重读全部公开文档')
            ->addOption('limit', null, Option::VALUE_OPTIONAL, '本次最多处理多少篇', 500)
            ->setDescription('扫描公开文档，抽取正文并建立检索索引');
    }

    protected function execute(Input $input, Output $output)
    {
        SchemaService::ensure();
        $force = (bool) $input->getOption('force');
        $limit = max(1, (int) $input->getOption('limit'));
        $result = DocLibrary::rebuildAll($force, $limit);
        $output->writeln(sprintf(
            '文档索引完成：共 %d，成功 %d，跳过 %d，失败 %d',
            (int) $result['total'],
            (int) $result['ok'],
            (int) $result['skip'],
            (int) $result['fail']
        ));
        foreach (($result['errors'] ?? []) as $error) {
            $output->writeln(' - ' . $error);
        }
        return 0;
    }
}
