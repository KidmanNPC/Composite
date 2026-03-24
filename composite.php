<?php

namespace RefactoringGuru\Composite\Conceptual;
echo "<pre>";

abstract class Component
{
    protected $parent;

    public function setParent(?Component $parent)
    {
        $this->parent = $parent;
    }

    public function getParent(): Component
    {
        return $this->parent;
    }

    // method add & remove ada di base class
    // sehingga semua elemen bisa diperlakukan seragam
    public function add(Component $component): void {}
    public function remove(Component $component): void {}

    public function isComposite(): bool
    {
        return false;
    }

    abstract public function operation(): string;
}

class Leaf extends Component
{
    public function operation(): string
    {
        return "Leaf";
    }
}

class Composite extends Component
{
    protected $children;

    public function __construct()
    {
        $this->children = new \SplObjectStorage();
    }

    public function add(Component $component): void
    {
        $this->children->attach($component);
        $component->setParent($this);
    }

    public function remove(Component $component): void
    {
        $this->children->detach($component);
        $component->setParent(null);
    }

    public function isComposite(): bool
    {
        return true;
    }

    public function operation(): string
    {
        $results = [];
        foreach ($this->children as $child) {
            $results[] = $child->operation(); // cukup 1 cara untuk semua!
        }
        return "Branch(" . implode("+", $results) . ")";
    }
}

// Client tidak perlu tahu tipe konkret objeknya
function clientCode(Component $component)
{
    echo "RESULT: " . $component->operation();
}

$simple = new Leaf();
echo "Client: I've got a simple component:\n";
clientCode($simple);
echo "\n\n";

$tree = new Composite();
$branch1 = new Composite();
$branch1->add(new Leaf()); // cukup add() untuk semua tipe!
$branch1->add(new Leaf());
$branch2 = new Composite();
$branch2->add(new Leaf());
$tree->add($branch1); // tidak perlu tahu ini Leaf atau Composite
$tree->add($branch2);
echo "Client: Now I've got a composite tree:\n";
clientCode($tree);
echo "\n\n";

// Client tidak perlu cek tipe objek sama sekali!
function clientCode2(Component $component1, Component $component2)
{
    if ($component1->isComposite()) {
        $component1->add($component2);
    }
    echo "RESULT: " . $component1->operation();
}

echo "Client: I don't need to check the components classes even when managing the tree:\n";
clientCode2($tree, $simple);