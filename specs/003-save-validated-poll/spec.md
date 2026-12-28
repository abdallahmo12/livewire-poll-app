# Feature Specification: Save Validated Poll

**Feature Branch**: `003-save-validated-poll`

**Created**: 2026-12-27

**Status**: Draft

**Input**: User description: "New Feature Phase : in this createPoll action will communicate with DB to save poll and associated options then add validation rules on the Component props : title : required | min: 3| max: 255 options : required | array | min: 1 | max: 10 options.* : required | min: 3 | max: 255 add live validate on all fields when typing using Livewire methods. add error directives under title and under each option with error message. validate test cases and validate to add valid data to poll and to option tables."

## Clarifications

### Session 2026-12-27

- Q: What should happen when a visitor presses Enter while typing in the title or an option field? → A: Do nothing; only the buttons act.
- Q: Should a poll be allowed to have two options with the same text? → A: Yes, allow duplicates; only the requested rules apply.
- Q: What should the visitor see right after a poll is saved? → A: A cleared form with a short "Poll created" message.
- Q: What should "Add Option" do when the form already has 10 options? → A: Add no row and show the "at most 10 options" message.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Save a Poll with Its Options (Priority: P1)

A visitor fills in the poll title and its options, presses "Create Poll", and the poll is stored together with every option they entered.

**Why this priority**: Saving is the purpose of the form. Until it works, everything typed into the form is lost.

**Independent Test**: Enter a valid title and three valid options, press "Create Poll", and confirm that exactly one poll with that title and exactly three options belonging to it are stored.

**Acceptance Scenarios**:

1. **Given** a title "Favourite language" and options "PHP", "Python", and "Ruby", **When** the visitor presses "Create Poll", **Then** one poll with that title is stored, along with three options that have those names, belong to that poll, and keep the order shown on the form.
2. **Given** a poll was just saved, **When** the form is shown again, **Then** it has an empty title, one empty option, no error messages, and a "Poll created" message.
3. **Given** the visitor removed a middle option before saving, **When** they press "Create Poll", **Then** only the remaining options are stored.
4. **Given** a valid form, **When** storing any part of the poll fails, **Then** neither the poll nor any of its options remain stored, and the entered values stay on the form.

---

### User Story 2 - Block Invalid Polls (Priority: P2)

A visitor who presses "Create Poll" with missing or invalid values sees what is wrong beside each affected field, and nothing is stored.

**Why this priority**: It keeps incomplete polls out of the stored data and tells the visitor how to fix them.

**Independent Test**: Press "Create Poll" on the untouched form and confirm that errors appear under the title and under "Option 1", and that no poll or option is stored.

**Acceptance Scenarios**:

1. **Given** the untouched form, **When** the visitor presses "Create Poll", **Then** a "required" message appears under the title and under "Option 1", and nothing is stored.
2. **Given** a valid title and options "PHP" and "Go", **When** the visitor presses "Create Poll", **Then** a "too short" message appears under "Option 2" only, nothing is stored, and all entered values are kept.
3. **Given** a title or option longer than 255 characters, **When** the visitor presses "Create Poll", **Then** a "too long" message appears under that field and nothing is stored.
4. **Given** a valid title and no option rows, **When** the visitor presses "Create Poll", **Then** a message says at least one option is required and nothing is stored.
5. **Given** more than 10 options are submitted, **When** the save is attempted, **Then** a message says at most 10 options are allowed and nothing is stored.

---

### User Story 3 - See Errors While Typing (Priority: P3)

While the visitor types in the title or an option, that field is checked and its message appears, changes, or disappears without pressing "Create Poll".

**Why this priority**: Early feedback makes the form easier to complete, but the checks on saving already protect the stored data.

**Independent Test**: Type "ab" in the title and confirm a "too short" message appears under it; type a third character and confirm the message disappears.

**Acceptance Scenarios**:

1. **Given** an empty title, **When** the visitor types "ab", **Then** a "too short" message appears under the title without a page reload.
2. **Given** the title shows an error, **When** the visitor types enough to make it valid, **Then** the message disappears.
3. **Given** several option rows, **When** the visitor types an invalid value in one of them, **Then** the message appears under that row only.
4. **Given** the visitor has only typed in the title, **When** the title is checked, **Then** untouched option fields show no errors.
5. **Given** an option row shows an error, **When** the visitor removes a different row, **Then** the message stays with its own row; removing the row with the error removes its message.

---

### Edge Cases

- Values of exactly 3 and exactly 255 characters are accepted, as are polls with exactly 1 and exactly 10 options.
- Spaces at the start and end of a value do not count towards its length and are not stored. A value of only spaces counts as empty.
- With 10 options already on the form, pressing "Add Option" adds no row and shows the "at most 10 options" message. That message clears once a row is removed.
- Removing every option is still allowed while editing. The "at least one option" message is shown in the options area, because there is no row to show it under.
- Two options with the same text are accepted, and each is stored as its own option.
- Pressing "Create Poll" repeatedly while a save is in progress stores only one poll.
- Pressing Enter in the title or an option field does nothing: it adds no option, does not save the poll, does not reload the page, and keeps all entered values.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The form MUST provide a "Create Poll" button, placed below the options, that submits the poll.
- **FR-002**: Submitting a valid form MUST store one poll with the entered title and one option for each option row, each belonging to that poll and stored in display order.
- **FR-003**: The poll and its options MUST be stored together or not at all.
- **FR-004**: The title MUST be required and between 3 and 255 characters long.
- **FR-005**: The poll MUST have a list of at least 1 and at most 10 options.
- **FR-006**: Every option MUST be required and between 3 and 255 characters long. Option text MUST NOT be required to be unique within a poll.
- **FR-007**: Lengths MUST be measured, and values stored, without leading or trailing spaces.
- **FR-008**: Every rule in FR-004 to FR-006 MUST be checked on submission, whether or not it was already checked while typing. If any rule fails, nothing MUST be stored and all entered values MUST be kept.
- **FR-009**: The title and every option MUST be checked while the visitor types, without a page reload, updating the message for the edited field only.
- **FR-010**: An error message MUST appear directly under the title or option it concerns. Messages about the number of options MUST appear in the options area.
- **FR-011**: Error messages MUST name the field as the visitor sees it (for example "Option 2") and state the rule that failed.
- **FR-012**: When the form already has 10 options, "Add Option" MUST add no row and MUST show the "at most 10 options" message.
- **FR-013**: After a successful save, the form MUST return to an empty title and one empty option, with no errors, and show a short "Poll created" message. The message MUST disappear once the visitor starts on the next poll by typing or by adding or removing an option.
- **FR-014**: Automated tests MUST cover the acceptance scenarios, including the exact limits of each rule. They MUST confirm that valid data reaches both the poll and option stores and that invalid data reaches neither.
- **FR-015**: Existing behaviour for adding, removing, and renumbering options with their buttons MUST keep working.
- **FR-016**: Pressing Enter in the title or an option field MUST NOT add an option or submit the poll. Only the form's buttons trigger actions.

### Key Entities

- **Poll**: The stored question. It has a title and owns the options saved with it.
- **Option**: One stored choice. It has a name, taken from an option row, and belongs to exactly one poll.
- **Poll draft**: The unsaved form contents: one title and an ordered list of option values. It becomes a Poll and its Options only when valid and submitted.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: 100% of valid submissions store exactly one poll and exactly the options shown on the form.
- **SC-002**: 100% of invalid submissions store nothing and show a message for every invalid field.
- **SC-003**: Error messages appear or clear within 1 second after the visitor pauses typing, under normal local conditions.
- **SC-004**: A first-time visitor can create a poll with three options in under 1 minute.
- **SC-005**: Every acceptance scenario that can be automated has a passing test, and all tests from earlier phases still pass.

## Assumptions

- This phase replaces parts of the `002-create-poll-form` specification: its ban on saving and on a submit button (FR-010), its unlimited option count, its lack of checks while editing, and Enter adding an option.
- The stored poll and option records from `001-poll-option-vote-models` are reused without changing their structure. An option row's text is stored as the option's name.
- The description does not mention a submit button. The "Create Poll" button in FR-001 is the chosen default.
- No sign-in is required to create a poll, as in the previous phase.
- Listing, editing, deleting, and voting on polls are out of scope.
- Implementation constraints given by the request, to be carried into planning: a `createPoll` action on the existing Livewire component; rules `title: required|min:3|max:255`, `options: required|array|min:1|max:10`, and `options.*: required|min:3|max:255`; live validation through Livewire methods; and error directives under the title and each option.
- Project constitution constraints apply: no custom JavaScript, and the acceptance scenarios are covered by automated tests.
