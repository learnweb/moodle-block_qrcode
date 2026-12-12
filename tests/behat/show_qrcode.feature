@block @block_qrcode @show_qrcode
Feature: Display the QR code block
  In order to see a QR code
  As a student

  Background:
    Given the following "courses" exist:
      | fullname | shortname | category |
      | Course 1 | Crs1 | 0 |
    And the following "users" exist:
      | username | firstname | lastname | email | idnumber |
      | teacher1 | Teacher | 1 | teacher1@example.com | T1 |
      | student1 | Student | 1 | student1@example.com | S1 |
      | student2 | Student | 2 | student2@example.com | S2 |
    And the following "course enrolments" exist:
      | user | course | role |
      | teacher1 | Crs1 | editingteacher |
      | student1 | Crs1 | student        |
    And the following "blocks" exist:
      | blockname      | contextlevel | reference | pagetypepattern | defaultregion |
      | qrcode         | Course       | Crs1      | course-view-*   | site-post     |

  @javascript
  Scenario: Only enrolled students are able to see the QR code and they don't see the download button
    Given I log in as "student1"
    And I am on "Course 1" course homepage
    Then ".block_qrcode-code" "css_element" should be visible
    And "Download QR code" "button" should not exist
    And I log out
    And I log in as "student2"
    And I am on "Course 1" course homepage
    Then "QR code" "block" should not exist
