<?php
require $argv[1].'/vendor/autoload.php';
// prints fixer result per input; class file chosen by argv[2]
require $argv[2];
use PhpCsFixer\Fixer\Alias\NoMixedEchoPrintFixer; use PhpCsFixer\Tokenizer\Tokens;
fwrite(STDERR, (new ReflectionClass(NoMixedEchoPrintFixer::class))->getFileName()."\n");
$n = <<<'N'
echo "x" ?>
echo "x", "y" ?>
echo "{$a[1]}, x";
echo "{$a[1]}, x", 1;
echo "${a}, x";
echo "${a}", 2;
echo "${a[1]};,", 2;
echo "{$a->b(1, 2)};";
echo "$a[1],$b;";
echo "$a[1]", $b;
echo "{$f(function () { return 1; })}", 2;
echo "{$f(function () { return 1; })}";
echo `ls {$a[1]}, x`;
echo `ls {$a[1]}, x`, 2;
echo <<<X~  {$a[1]}, ; {$f(1, 2)}~  X;
echo <<<X~  {$a[1]}, ;~  X, 2;
echo <<<'X'~  a, b;~  X;
echo new class { public $a = 1, $b = 2; function __toString(): string { return ""; } };
echo new class { public $a = 1; function __toString(): string { return ""; } };
echo new class { public $a = 1; function __toString(): string { return ""; } }, 2;
echo new class(1, 2) { public $a = 1; function __toString(): string { return ""; } }, 2;
echo /* a, b; */ 1;
echo 1 // a, b;~;
echo 1 /* ; */, 2;
if ($a): echo 1; elseif ($b): echo 1, 2; else: echo f(function () { return 1; }), 3; endif;
foreach ($a as $b): echo $b ?><?php endforeach;
foreach ($a as $b): echo $b, 1 ?><?php endforeach;
echo f(function () { echo 1; echo 2, 3; }), 4;
echo f(function () { echo 1; echo 2, 3; });
echo f(function () { ?>a, b<?php }), 4;
echo f(function () { ?>a, b<?php });
echo [1, 2][0];
echo [1, 2][0], 3;
echo [f(function () { return 1; }), 2][0], 3;
echo $a[f(function () { return 1; })], 3;
echo $a[f(function () { return 1; })];
echo $a->{f(function () { return 1; })}, 3;
echo $a->{f(function () { return 1; })};
echo ${f(function () { return 1; })}, 3;
echo A::{f(1, 2)}, 3;
echo A::{f(1, 2)};
echo [$a, $b] = f();
echo ([$a, $b] = f())[0], 3;
echo f(fn() => 1), 3;
echo f(fn() => [1, 2]);
echo (function () { return 1; })(), 3;
echo ($a), ($b);
echo ($a) . ($b);
echo f(function () { return 1; }) and die;
echo match ($a) { 1, 2 => "a", default => "b" };
echo match ($a) { 1, 2 => "a", default => "b" }, 3;
echo match ($a) { 1 => f(function () { return 1; }) }, 3;
echo f(#[A(1, 2), B] fn() => 1);
echo f(#[A(1, 2), B] function () { return 1; }), 3;
echo #[A, B] fn() => 1;
echo new #[A, B] class { public int $a { get => 1; set { $this->a = 1; } } }, 3;
echo new #[A, B] class { public int $a { get => 1; set { $this->a = 1; } } };
echo $a |> f(...), 3;
echo 1, 2,3;
class E { const ECHO = 1, B = 2; function echo($a, $b) { return $this->echo(1, 2); } } echo E::ECHO; f(echo: 1, b: 2);
switch ($a) { case 1: echo 1; case f(2, 3): echo 1, 2; }
declare(ticks=1) echo 1, 2;
while (1) echo f(function () { return 1; }), PHP_EOL;
echo 1; __halt_compiler(); a, b
echo $a{f(1, 2)};
echo $a{f(function () { return 1; })}, 2;
N;
foreach (explode("\n", $n) as $k => $s) {
  $src = '<?php '.str_replace('~', "\n", $s);
  try { token_get_all($src, TOKEN_PARSE); } catch (Throwable $e) { printf("%02d SKIP-INPUT %s\n", $k, $e->getMessage()); continue; }
  try {
    Tokens::clearCache(); $t = Tokens::fromCode($src); $f = new NoMixedEchoPrintFixer(); $f->configure(['use' => 'print']);
    $before = $t->generateCode(); if ($f->isCandidate($t)) $f->fix(new SplFileInfo(__FILE__), $t); $o = $t->generateCode();
    try { token_get_all($o, TOKEN_PARSE); $v = 'valid'; } catch (Throwable $e) { $v = 'INVALID'; }
  } catch (Throwable $e) { $o = get_class($e).$e->getMessage(); $v = 'CRASH'; }
  printf("%02d %s %s\n", $k, $v, str_replace("\n", '~', substr($o, 6)));
}
