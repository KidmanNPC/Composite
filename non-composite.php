<?php

namespace RefactoringGuru\Composite\WithoutComposite;
echo "<pre>";

// Kelas terpisah untuk elemen sederhana
class Leaf
{
    public function operation(): string
    {
        return "Leaf";
    }
}

// Kelas terpisah untuk elemen kompleks
class Composite
{
    private array $leaves = [];      // array khusus untuk Leaf
    private array $composites = [];  // array khusus untuk Composite

    public function addLeaf(Leaf $leaf): void
    {
        $this->leaves[] = $leaf;
    }

    public function addComposite(Composite $composite): void
    {
        $this->composites[] = $composite;
    }

    public function operation(): string
    {
        $results = [];

        // harus looping terpisah untuk Leaf
        foreach ($this->leaves as $leaf) {
            $results[] = $leaf->operation();
        }

        // harus looping terpisah untuk Composite
        foreach ($this->composites as $composite) {
            $results[] = $composite->operation();
        }

        return "Branch(" . implode("+", $results) . ")";
    }
}

// Client harus tahu perbedaan Leaf dan Composite
function clientCode(Leaf|Composite $component)
{
    if ($component instanceof Leaf) {
        echo "RESULT: " . $component->operation();
    } elseif ($component instanceof Composite) {
        echo "RESULT: " . $component->operation();
    }
}

// Simple component
$simple = new Leaf();
echo "Client: I've got a simple component:\n";
clientCode($simple);
echo "\n\n";

// Composite tree - harus pakai addLeaf() dan addComposite() secara terpisah
$tree = new Composite();
$branch1 = new Composite();
$branch1->addLeaf(new Leaf()); // tidak bisa pakai add() biasa
$branch1->addLeaf(new Leaf());
$branch2 = new Composite();
$branch2->addLeaf(new Leaf());
$tree->addComposite($branch1); // harus tahu ini Composite
$tree->addComposite($branch2); // harus tahu ini Composite
echo "Client: Now I've got a composite tree:\n";
clientCode($tree);
echo "\n\n";

// Client harus cek tipe objek secara manual!
function clientCode2(Leaf|Composite $component1, Leaf|Composite $component2)
{
    if ($component1 instanceof Composite) {
        if ($component2 instanceof Leaf) {
            $component1->addLeaf($component2);    // harus tahu tipenya Leaf
        } elseif ($component2 instanceof Composite) {
            $component1->addComposite($component2); // harus tahu tipenya Composite
        }
    }
    echo "RESULT: " . $component1->operation();
}

echo "Client: I need to check component classes when managing the tree:\n";
clientCode2($tree, $simple);