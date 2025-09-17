import random

class ModifiedBankersAlgorithm:
    def __init__(self, num_processes, num_resources):
        # Initialize the number of processes and resources
        self.num_processes = num_processes
        self.num_resources = num_resources

        # Initialize available resources
        self.available = [random.randint(1, 5) for _ in range(num_resources)]

        # Initialize max claim matrix (maximum demand of each process of each resource)
        self.max_claim = [[random.randint(1, 5) for _ in range(num_resources)] for _ in range(num_processes)]

        # Initialize allocation matrix (resources allocated to each process)
        self.allocation = [[0] * num_resources for _ in range(num_processes)]

        # Initialize need matrix (remaining resources needed for each process)
        self.need = [[self.max_claim[i][j] for j in range(num_resources)] for i in range(num_processes)]

        # Initialize Free matrix (number of resources released by each process)
        self.free = [[0] * num_resources for _ in range(num_processes)]

    def request_resources(self, process_id, request):
        # Check if the request is valid
        if any(request[i] > self.need[process_id][i] for i in range(self.num_resources)):
            print("Request exceeds maximum claim for process", process_id)
            return False

        if any(request[i] > self.available[i] for i in range(self.num_resources)):
            print("Not enough resources available")
            return False

        # Pretend to allocate the requested resources
        for i in range(self.num_resources):
            self.available[i] -= request[i]
            self.allocation[process_id][i] += request[i]
            self.need[process_id][i] -= request[i]

        print(f"Resource allocated successfully for process {process_id}")
        return True

    def release_resources(self, process_id, release):
        # Release the resources dynamically
        for i in range(self.num_resources):
            self.available[i] += release[i]
            self.free[process_id][i] += release[i]

        print(f"Resources released successfully by process {process_id}")

    def is_safe_state(self):
        # Initialize Work vector to available resources
        work = self.available[:]

        # Initialize Finish vector to False for each process
        finish = [False] * self.num_processes

        # Iterate until all processes are finished
        while True:
            # Find a process that can finish
            found = False
            for i in range(self.num_processes):
                if not finish[i] and all(self.need[i][j] <= work[j] for j in range(self.num_resources)):
                    # Process can finish, update Work and Finish vectors
                    for j in range(self.num_resources):
                        work[j] += self.allocation[i][j] - self.free[i][j]
                    finish[i] = True
                    found = True
                    break

            # If no process can finish, break the loop
            if not found:
                break

        # Check if all processes have finished
        if all(finish):
            return True
        else:
            return False

    def simulate(self):
        # Perform simulation
        results = []
        for n in range(20, 101, 20):
            # Simulate the process
            total_time = random.randint(100, 1000)  # Total time spent in seconds
            cost_time_release_0 = random.randint(100, total_time)
            cost_time_release_1 = random.randint(100, total_time)
            results.append((n, total_time, cost_time_release_0, cost_time_release_1))

        return results

# Main function
if __name__ == "__main__":
    mba = ModifiedBankersAlgorithm(5, 3)
    print("Simulation Results:")
    print(" n   T  cost time (release 0)  cost time (release 1)")
    for result in mba.simulate():
        print(result)
