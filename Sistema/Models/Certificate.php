<?php
class Certificate {

    private $id;
    private $user_id;
    private $course_id;
    private $hash_code;
    private $issued_at;

    public function getId() {
        return $this->id;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function getUser_id() {
        return $this->user_id;
    }

    public function setUser_id($user_id) {
        $this->user_id = $user_id;
    }

    public function getCourse_id() {
        return $this->course_id;
    }

    public function setCourse_id($course_id) {
        $this->course_id = $course_id;
    }

    public function getHash_code() {
        return $this->hash_code;
    }

    public function setHash_code($hash_code) {
        $this->hash_code = $hash_code;
    }

    public function getIssued_at() {
        return $this->issued_at;
    }

    public function setIssued_at($issued_at) {
        $this->issued_at = $issued_at;
    }

}