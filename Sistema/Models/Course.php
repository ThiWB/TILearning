<?php
class Course {

    private $id;
    private $title;
    private $description;
    private $instructor_id;

    public function getId() {
        return $this->id;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function getTitle() {
        return $this->title;
    }

    public function setTitle($title) {
        $this->title = $title;
    }

    public function getDescription() {
        return $this->description;
    }

    public function setDescription($description) {
        $this->description = $description;
    }

    public function getInstructor_id() {
        return $this->instructor_id;
    }

    public function setInstructor_id($instructor_id) {
        $this->instructor_id = $instructor_id;
    }

}