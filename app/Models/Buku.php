<?php

namespace App\Models;

use Illuminate\Support\Facades\Storage;

class Buku
{
    private static $fileName = 'buku.json';
    
    public $id;
    public $judul;
    public $penulis;
    public $isbn;
    public $tahun_terbit;
    public $deskripsi;
    
    // Data awal dalam array
    private static $initialData = [
        [
            'id' => 1,
            'judul' => 'Laravel: Up & Running',
            'penulis' => 'Matt Stauffer',
            'isbn' => '978-1491936672',
            'tahun_terbit' => 2019,
            'deskripsi' => 'A comprehensive guide to building modern web applications with Laravel framework.'
        ],
        [
            'id' => 2,
            'judul' => 'Clean Code',
            'penulis' => 'Robert C. Martin',
            'isbn' => '978-0132350884',
            'tahun_terbit' => 2008,
            'deskripsi' => 'A handbook of agile software craftsmanship with practical guidelines for writing clean, readable code.'
        ],
        [
            'id' => 3,
            'judul' => 'Design Patterns',
            'penulis' => 'Gang of Four',
            'isbn' => '978-0201633610',
            'tahun_terbit' => 1994,
            'deskripsi' => 'Elements of reusable object-oriented software design patterns.'
        ]
    ];
    
    public function __construct($data = [])
    {
        $this->id = $data['id'] ?? null;
        $this->judul = $data['judul'] ?? '';
        $this->penulis = $data['penulis'] ?? '';
        $this->isbn = $data['isbn'] ?? '';
        $this->tahun_terbit = $data['tahun_terbit'] ?? null;
        $this->deskripsi = $data['deskripsi'] ?? '';
    }
    
    public static function all()
    {
        // Get initial data and JSON data
        $initialData = self::$initialData;
        $jsonData = self::loadDataFromJson();
        
        // Get updated versions and deleted IDs
        $deletedIds = [];
        $updatedVersions = [];
        $newData = [];
        
        foreach ($jsonData as $item) {
            if (isset($item['deleted_id'])) {
                $deletedIds[] = $item['deleted_id'];
            } elseif (isset($item['is_updated']) && $item['is_updated']) {
                // This is an updated version of initial data
                $updatedVersions[$item['id']] = $item;
            } else {
                // This is truly new data
                if (isset($item['id'])) {
                    $newData[] = $item;
                }
            }
        }
        
        // Process initial data: use updated version if exists, or original if not deleted
        $processedInitialData = [];
        foreach ($initialData as $book) {
            if (!in_array($book['id'], $deletedIds)) {
                if (isset($updatedVersions[$book['id']])) {
                    // Use updated version instead of original
                    $processedInitialData[] = $updatedVersions[$book['id']];
                } else {
                    // Use original data
                    $processedInitialData[] = $book;
                }
            }
        }
        
        // Merge processed initial data with truly new data
        $allData = array_merge($processedInitialData, $newData);
        $books = [];
        
        foreach ($allData as $bookData) {
            $books[] = new self($bookData);
        }

        // Sort books by ID in ascending order (1, 2, 3, ...)
        usort($books, function($a, $b) {
            return $a->id <=> $b->id;
        });

        return $books;
    }    public static function find($id)
    {
        // Get initial data and JSON data
        $initialData = self::$initialData;
        $jsonData = self::loadDataFromJson();
        
        // Get updated versions and deleted IDs
        $deletedIds = [];
        $updatedVersions = [];
        $newData = [];
        
        foreach ($jsonData as $item) {
            if (isset($item['deleted_id'])) {
                $deletedIds[] = $item['deleted_id'];
            } elseif (isset($item['is_updated']) && $item['is_updated']) {
                // This is an updated version of initial data
                $updatedVersions[$item['id']] = $item;
            } else {
                // This is truly new data - also check by ID
                if (isset($item['id'])) {
                    $newData[$item['id']] = $item;
                }
            }
        }
        
        // Check if looking for updated version of initial data
        if (isset($updatedVersions[$id])) {
            return new self($updatedVersions[$id]);
        }
        
        // Check in truly new data
        if (isset($newData[$id])) {
            return new self($newData[$id]);
        }
        
        // Check in initial data (only if not deleted and not updated)
        if (!in_array($id, $deletedIds) && !isset($updatedVersions[$id])) {
            foreach ($initialData as $bookData) {
                if ($bookData['id'] == $id) {
                    return new self($bookData);
                }
            }
        }
        
        return null;
    }
    
    public static function findByIsbn($isbn, $excludeId = null)
    {
        // Get initial data and JSON data
        $initialData = self::$initialData;
        $jsonData = self::loadDataFromJson();
        
        // Get updated versions and deleted IDs
        $deletedIds = [];
        $updatedVersions = [];
        $newData = [];
        
        foreach ($jsonData as $item) {
            if (isset($item['deleted_id'])) {
                $deletedIds[] = $item['deleted_id'];
            } elseif (isset($item['is_updated']) && $item['is_updated']) {
                // This is an updated version of initial data
                $updatedVersions[$item['id']] = $item;
            } else {
                // This is truly new data
                $newData[] = $item;
            }
        }
        
        // Check in updated versions first
        foreach ($updatedVersions as $bookData) {
            if (isset($bookData['isbn']) && $bookData['isbn'] == $isbn && $bookData['id'] != $excludeId) {
                return new self($bookData);
            }
        }
        
        // Check in truly new data
        foreach ($newData as $bookData) {
            if (isset($bookData['isbn']) && $bookData['isbn'] == $isbn && $bookData['id'] != $excludeId) {
                return new self($bookData);
            }
        }
        
        // Check in initial data (only if not deleted and not updated)
        foreach ($initialData as $bookData) {
            if (!in_array($bookData['id'], $deletedIds) && 
                !isset($updatedVersions[$bookData['id']]) &&
                isset($bookData['isbn']) && 
                $bookData['isbn'] == $isbn && 
                $bookData['id'] != $excludeId) {
                return new self($bookData);
            }
        }
        
        return null;
    }
    
    public function save()
    {
        if ($this->id) {
            // Update existing book
            $jsonData = self::loadDataFromJson();
            $found = false;
            
            // First check if it's already in JSON data (updated or new entry)
            foreach ($jsonData as $key => $bookData) {
                if (isset($bookData['id']) && $bookData['id'] == $this->id) {
                    // Update existing JSON entry
                    $updatedData = $this->toArray();
                    
                    // Preserve is_updated flag if it exists
                    if (isset($bookData['is_updated'])) {
                        $updatedData['is_updated'] = true;
                    }
                    
                    $jsonData[$key] = $updatedData;
                    self::saveDataToJson($jsonData);
                    $found = true;
                    break;
                }
            }
            
            // If not found in JSON, check if it's in initial data
            if (!$found) {
                foreach (self::$initialData as $bookData) {
                    if ($bookData['id'] == $this->id) {
                        // This is an update to initial data, add to JSON with update flag
                        $updatedData = $this->toArray();
                        $updatedData['is_updated'] = true;
                        $jsonData[] = $updatedData;
                        self::saveDataToJson($jsonData);
                        $found = true;
                        break;
                    }
                }
            }
        } else {
            // Create new book
            $this->id = self::generateId();
            $jsonData = self::loadDataFromJson();
            $newData = $this->toArray();
            // Don't add is_updated for truly new data
            $jsonData[] = $newData;
            self::saveDataToJson($jsonData);
        }
        
        return true;
    }
    
    public function delete()
    {
        $jsonData = self::loadDataFromJson();
        $found = false;
        
        // Remove from JSON data if exists (check for valid entries only)
        foreach ($jsonData as $key => $bookData) {
            if (isset($bookData['id']) && $bookData['id'] == $this->id) {
                unset($jsonData[$key]);
                $found = true;
                break;
            }
        }
        
        // If it's initial data being deleted, mark it as deleted in JSON
        if (!$found) {
            // Check if this ID exists in initial data
            $isInitialData = false;
            foreach (self::$initialData as $initialBook) {
                if ($initialBook['id'] == $this->id) {
                    $isInitialData = true;
                    break;
                }
            }
            
            if ($isInitialData) {
                $jsonData[] = ['deleted_id' => $this->id];
            }
        }
        
        // Reindex array
        $jsonData = array_values($jsonData);
        self::saveDataToJson($jsonData);
        
        return true;
    }
    
    public function toArray()
    {
        return [
            'id' => $this->id,
            'judul' => $this->judul,
            'penulis' => $this->penulis,
            'isbn' => $this->isbn,
            'tahun_terbit' => $this->tahun_terbit,
            'deskripsi' => $this->deskripsi,
        ];
    }
    
    public static function debugData()
    {
        $initialData = self::$initialData;
        $jsonData = self::loadDataFromJson();
        
        return [
            'initial_data' => $initialData,
            'json_data' => $jsonData,
            'json_file_path' => storage_path('app/buku.json'),
            'json_file_exists' => file_exists(storage_path('app/buku.json'))
        ];
    }
    
    public static function resetIds()
    {
        // Reset JSON file to empty
        self::saveDataToJson([]);
        
        // This will force all data to use initial data only
        // Next new book will get ID 4 (after initial data IDs 1,2,3)
        return true;
    }
    
    private static function loadDataFromJson()
    {
        if (!Storage::exists(self::$fileName)) {
            return [];
        }
        
        $json = Storage::get(self::$fileName);
        return json_decode($json, true) ?? [];
    }
    
    private static function saveDataToJson($data)
    {
        Storage::put(self::$fileName, json_encode($data, JSON_PRETTY_PRINT));
    }
    
    private static function generateId()
    {
        $initialData = self::$initialData;
        $jsonData = self::loadDataFromJson();
        $maxId = 0;
        
        // Check initial data
        foreach ($initialData as $bookData) {
            if (isset($bookData['id']) && $bookData['id'] > $maxId) {
                $maxId = $bookData['id'];
            }
        }
        
        // Check JSON data (skip deleted_id entries)
        foreach ($jsonData as $bookData) {
            if (isset($bookData['id']) && $bookData['id'] > $maxId) {
                $maxId = $bookData['id'];
            }
        }
        
        return $maxId + 1;
    }
    
    public function validate()
    {
        $errors = [];
        
        if (empty($this->judul)) {
            $errors['judul'] = 'Judul harus diisi';
        }
        
        if (empty($this->penulis)) {
            $errors['penulis'] = 'Penulis harus diisi';
        }
        
        if (empty($this->isbn)) {
            $errors['isbn'] = 'ISBN harus diisi';
        } else {
            $existingBook = self::findByIsbn($this->isbn, $this->id);
            if ($existingBook) {
                $errors['isbn'] = 'ISBN sudah digunakan';
            }
        }
        
        if (empty($this->tahun_terbit)) {
            $errors['tahun_terbit'] = 'Tahun terbit harus diisi';
        } elseif (!is_numeric($this->tahun_terbit) || $this->tahun_terbit < 1000 || $this->tahun_terbit > date('Y')) {
            $errors['tahun_terbit'] = 'Tahun terbit tidak valid';
        }
        
        return $errors;
    }
    
    public static function getStatistics()
    {
        // Get initial data and JSON data
        $initialData = self::$initialData;
        $jsonData = self::loadDataFromJson();
        
        $deletedIds = [];
        $updatedIds = [];
        $newBooksCount = 0;
        
        foreach ($jsonData as $item) {
            if (isset($item['deleted_id'])) {
                $deletedIds[] = $item['deleted_id'];
            } elseif (isset($item['is_updated']) && $item['is_updated']) {
                $updatedIds[] = $item['id'];
            } else {
                $newBooksCount++;
            }
        }
        
        // Count initial data: original + updated - deleted
        $initialBooksCount = 0;
        $updatedBooksCount = 0;
        
        foreach ($initialData as $book) {
            if (!in_array($book['id'], $deletedIds)) {
                if (in_array($book['id'], $updatedIds)) {
                    $updatedBooksCount++;
                } else {
                    $initialBooksCount++;
                }
            }
        }
        
        $totalBooks = $initialBooksCount + $updatedBooksCount + $newBooksCount;
        
        return [
            'total_books' => $totalBooks,
            'initial_books' => $initialBooksCount,      // Unchanged original data
            'new_books' => $newBooksCount,              // Truly new books
            'updated_books' => $updatedBooksCount       // Updated original data
        ];
    }
}