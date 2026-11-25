@theme @theme_comfort
Feature: Site home welcome and login page
  In order to make a good first impression
  As a site administrator
  I can show a welcome on the site home and a branded login page

  Background:
    # Moodle 5.2 new sites turn the Home page off (enablemyhome) and force login; visitors need both changed.
    Given the following config values are set as admin:
      | theme        | comfort |
      | enablemyhome | 1     |
      | forcelogin   | 0     |
    And the following "users" exist:
      | username | firstname | lastname |
      | student1 | Sam       | Learner  |

  Scenario: Visitors see the welcome with a Log in button
    When I am on site homepage
    Then I should see "Welcome to Acceptance test site" in the ".comfort-frontpage-hero" "css_element"
    And "Log in" "link" should exist in the ".comfort-frontpage-hero" "css_element"

  Scenario: Logged-in users are sent to their courses
    Given I log in as "student1"
    When I am on site homepage
    Then "My courses" "link" should exist in the ".comfort-frontpage-hero" "css_element"

  Scenario: The administrator sets the heading and text
    Given the following config values are set as admin:
      | frontpageheading | Learn with us              | theme_comfort |
      | frontpagetext    | <p>Short courses, real skills.</p> | theme_comfort |
    When I am on site homepage
    Then I should see "Learn with us" in the ".comfort-frontpage-hero" "css_element"
    And I should see "Short courses, real skills." in the ".comfort-frontpage-hero" "css_element"

  Scenario: The administrator turns the welcome off
    Given the following config values are set as admin:
      | frontpagehero | 0 | theme_comfort |
    When I am on site homepage
    Then ".comfort-frontpage-hero" "css_element" should not exist

  @javascript @accessibility
  Scenario: The site home and login page meet accessibility standards
    When I am on site homepage
    Then the page should meet accessibility standards with "wcag143" extra tests
    And I visit "/login/index.php"
    And the page should meet accessibility standards with "wcag143" extra tests
