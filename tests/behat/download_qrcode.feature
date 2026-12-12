@block @block_qrcode @download_qrcode
Feature: Download the QR code
  In order to download a QR code
  As a teacher

  Background:
    Given the following "courses" exist:
      | fullname | shortname | category |
      | Course 1 | Crs1      | 0        |
    And the following "users" exist:
      | username | firstname | lastname | email                | idnumber |
      | teacher1 | Teacher   | 1        | teacher1@example.com | T1       |
    And the following "course enrolments" exist:
      | user     | course | role           |
      | teacher1 | Crs1   | editingteacher |
    And the following "blocks" exist:
      | blockname      | contextlevel | reference | pagetypepattern | defaultregion |
      | qrcode         | Course       | Crs1      | course-view-*   | site-post     |

  @javascript
  Scenario: Teacher opens the download dialog
    Given I log in as "teacher1"
    And I am on "Course 1" course homepage
    Then ".block_qrcode-code" "css_element" should be visible
    And I click on "Download QR code" "button"
    And I should see "Format" in the "Download QR code" "dialogue"
    And I should see "Size" in the "Download QR code" "dialogue"
    And "Copy link" "button" should exist in the "Download QR code" "dialogue"
    And "Download" "button" should exist in the "Download QR code" "dialogue"
